<?php
header("Content-Type: application/json; charset=utf-8");
require "conexao.php"; // aqui você já tem $pdoM (MySQL) e $pdoS (SQL Server)

$arquivo = "cenario.json";
$cenario = $_GET["cenario"] ?? null;

// Carrega JSON
if (file_exists($arquivo)) {
    $dados = json_decode(file_get_contents($arquivo), true);
    if (!is_array($dados)) $dados = [];
} else {
    $dados = [];
}

// Função ANTIGA para buscar o valor de TRASEIRO (cenários originais)
function getMediaTraseiro($pdoS, $filial) {
    $sql = "
        SELECT
            CASE
                WHEN C.Cod_produto BETWEEN '20000' AND '29999' THEN 'MATERIA PRIMA'
                WHEN C.Cod_grupo_rend LIKE 'D%' AND C.Cod_produto NOT IN ('30168') THEN 'DIANTEIRO'
                WHEN C.Cod_grupo_rend LIKE 'T%' AND C.Cod_produto NOT IN ('30143','30170','30148','30326','30167') THEN 'TRASEIRO'
                WHEN C.Cod_grupo_rend LIKE 'C%' THEN 'COSTELA'
                WHEN C.Cod_grupo_rend LIKE 'M%' AND C.Cod_produto NOT IN ('35064','35069') THEN 'MIUDOS'
                ELSE 'OUTROS'
            END AS Grupo,
            CASE
                WHEN SUM(B.Qtde_pri) > 0 THEN SUM(B.Qtde_pri * B.Valor_unitario) / SUM(B.Qtde_pri)
                ELSE 0
            END AS Media_Rs_Kg
        FROM TBSAIDAS A
        INNER JOIN TBSAIDASITEM B ON A.Chave_fato = B.Chave_fato AND B.Num_subItem = 0
        INNER JOIN TBTIPOMVESTOQUE D ON A.COD_TIPO_MV = D.COD_TIPO_MV AND A.COD_DOCTO = D.COD_DOCTO
        INNER JOIN TBPRODUTO C ON B.Cod_produto = C.Cod_produto
        WHERE
            A.Status <> 'C'
            AND ((C.Cod_produto BETWEEN '30000' AND '39999') OR (C.Cod_produto BETWEEN '20000' AND '29999'))
            AND A.Cod_tipo_mv NOT IN ('T525')
            AND B.Cod_local IN ('01','04')
            AND A.Cod_filial = :filial
            AND A.Data_emissao >= DATEADD(DAY, -7, CAST(GETDATE() AS DATE))
            AND A.Data_emissao <= CAST(GETDATE() AS DATE)
            AND (
                D.Perfil_tmv IN ('VDA0301','VDA0302')
                OR A.Cod_tipo_mv IN ('T186','T570','T571','X520')
            )
        GROUP BY
            CASE
                WHEN C.Cod_produto BETWEEN '20000' AND '29999' THEN 'MATERIA PRIMA'
                WHEN C.Cod_grupo_rend LIKE 'D%' AND C.Cod_produto NOT IN ('30168') THEN 'DIANTEIRO'
                WHEN C.Cod_grupo_rend LIKE 'T%' AND C.Cod_produto NOT IN ('30143','30170','30148','30326','30167') THEN 'TRASEIRO'
                WHEN C.Cod_grupo_rend LIKE 'C%' THEN 'COSTELA'
                WHEN C.Cod_grupo_rend LIKE 'M%' AND C.Cod_produto NOT IN ('35064','35069') THEN 'MIUDOS'
                ELSE 'OUTROS'
            END
        HAVING
            CASE
                WHEN C.Cod_grupo_rend LIKE 'T%' AND C.Cod_produto NOT IN ('30143','30170','30148','30326','30167') THEN 'TRASEIRO'
                ELSE 'X'
            END = 'TRASEIRO'
    ";

    $stmt = $pdoS->prepare($sql);
    $stmt->execute([":filial" => $filial]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    return $row ? (float) $row["Media_Rs_Kg"] : 0;
}

// Função NOVA para buscar o preço médio (cenários 'Tradicional')
function getMediaTraseiroTradicional($pdoS, $filial) {
    $sql = "
        SELECT
            SUM(SI.Qtde_pri * SI.Valor_unitario) / SUM(SI.Qtde_pri) AS Preco_Medio_Ponderado_Traseiro
        FROM
            TBSAIDAS AS S
        INNER JOIN
            TBSAIDASITEM AS SI ON S.Chave_fato_orig_un = SI.Chave_fato
        INNER JOIN
            TBPRODUTO AS P ON SI.Cod_produto = P.Cod_produto
        WHERE
            S.COD_FILIAL = :filial
            AND S.COD_DOCTO = 'NE'
            AND S.Cod_tipo_mv = 'T520'
            AND S.Data_movto >= DATEADD(DAY, -7, CAST(GETDATE() AS DATE))
            AND LEFT(ISNULL(P.COD_GRUPO_REND, '00'), 1) = 'T'
            AND P.COD_GRUPO_REND NOT IN ('TM','TF','TR')
            AND P.Desc_produto_est NOT LIKE '%GRILL%'
            AND P.Desc_produto_est NOT LIKE '%1998%'
            AND SI.Qtde_pri > 0
    ";
    $stmt = $pdoS->prepare($sql);
    $stmt->execute([":filial" => $filial]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    // Retorna o valor calculado ou 0 se não houver resultado
    return $row ? (float) $row["Preco_Medio_Ponderado_Traseiro"] : 0;
}


// --- LÓGICA PRINCIPAL ---

if ($cenario) {
    // Carrega os dados do cenário selecionado a partir do JSON
    $saida = $dados[$cenario] ?? [];

    // Determina a filial base para a consulta MySQL (ex: 'xinguara_tradicional' usa 'Xinguara')
    $baseFilial = ucfirst(explode('_', $cenario)[0]);

    // 🔹 Dados do MySQL (sempre sobrescreve custoProducaoUnit e contribMiudos)
    try {
        $sql = "SELECT producao_cab, contrib_miudos FROM producao WHERE filial = :filial LIMIT 1";
        $stmt = $pdoM->prepare($sql);
        $stmt->execute([":filial" => $baseFilial]);
        if ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $saida["custoProducaoUnit"]  = $row["producao_cab"];
            $saida["contribMiudos"]      = $row["contrib_miudos"];
            $saida["custoProducaoUnit2"] = $row["producao_cab"];
            $saida["contribMiudos2"]     = $row["contrib_miudos"];
        }
    } catch (PDOException $e) {
        $saida["_erroMySQL"] = $e->getMessage();
    }

    // 🔹 Dados do SQL Server (lógica separada por tipo de cenário)
    try {
        // --- NOVOS CENÁRIOS 'TRADICIONAL' ---
        if ($cenario === "xinguara_tradicional" || $cenario === "altamira_tradicional") {
            $filial = ($cenario === "xinguara_tradicional") ? 100 : 200;
            $mediaTradicional = getMediaTraseiroTradicional($pdoS, $filial);
            
            // Sobrescreve os valores do JSON com o resultado da query para os dois campos
            $saida["boiVendaTR"] = $mediaTradicional;
            $saida["vacaVendaTR"] = $mediaTradicional;

        // --- CENÁRIOS ORIGINAIS ---
        } elseif ($cenario === "xinguara") {
            $saida["boiVendaTR"] = getMediaTraseiro($pdoS, 100);
        } elseif ($cenario === "altamira") {
            $saida["vacaVendaTR"] = getMediaTraseiro($pdoS, 200);
        }
    } catch (PDOException $e) {
        $saida["_erroSQLServer"] = $e->getMessage();
    }

    echo json_encode($saida, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    exit;
}

// Se não passou cenário, devolve só o JSON inteiro
echo json_encode($dados, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
?>