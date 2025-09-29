<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Frigorífico Valencio - Simulador de Cenários</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
/* ============================ */
/* ===== MELHORIAS DE CSS ===== */
/* ============================ */
:root {
  --header-height: 80px; /* Aumentado para mais presença */
  --primary-green: #28a745; /* Verde da sua logo */
  --dark-overlay: rgba(0, 0, 0, 0.7); /* Overlay para o fundo */
}

body {
  /* Fundo da sua imagem com overlay */
  background-image: linear-gradient(var(--dark-overlay), var(--dark-overlay)), url('img/background_frigorifico.png'); /* Assumindo que a imagem está em 'img/background_frigorifico.png' */
  background-size: cover;
  background-position: center;
  background-attachment: fixed; /* Fundo fixo para melhor visual */
  font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
  margin: 0;
  color: #e0e0e0; /* Cor do texto padrão para contrastar com o fundo escuro */
}

.header-controls {
  background-color: #1a1a1a; /* Cabeçalho mais escuro para contraste */
  padding: 0 2rem;
  height: var(--header-height);
  box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2); /* Sombra mais pronunciada */
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.header-title h4 {
  margin: 0;
  font-weight: 700; /* Mais negrito */
  color: #ffffff; /* Texto branco puro para destaque */
  font-size: 1.6rem; /* Título maior */
  letter-spacing: 1px;
}

.header-actions {
  display: flex;
  align-items: center;
  gap: 1.5rem;
}

.profile-selector {
  display: flex;
  align-items: center;
  gap: 0.75rem;
}

.profile-selector label {
    color: #ffffff; /* Label em branco */
}

#cenarioSelect {
  min-width: 350px;
  background-color: #333; /* Fundo do select escuro */
  color: #fff; /* Texto do select branco */
  border-color: #555; /* Borda sutil */
}

.action-buttons {
    display: flex;
    gap: 0.5rem;
}

/* Botões com o verde da logo */
.btn-primary {
  background-color: var(--primary-green) !important;
  border-color: var(--primary-green) !important;
  font-weight: 600;
  color: #fff;
}
.btn-primary:hover {
  background-color: #218838 !important; /* Um verde um pouco mais escuro no hover */
  border-color: #218838 !important;
}

.btn-dark {
  background-color: #4a4a4a !important; /* Botão salvar mais neutro */
  border-color: #4a4a4a !important;
  font-weight: 600;
  color: #fff;
}
.btn-dark:hover {
  background-color: #333 !important;
  border-color: #333 !important;
}

/* Garante que a área dos cenários comece abaixo do novo cabeçalho */
.cenarios-container.container-fluid {
    margin-top: 2rem; /* Mais espaçamento do cabeçalho */
}

/* Cards de cenário */
.cenario-card {
  /* AJUSTE: Trocado max-height por height para preencher o espaço vertical */
  overflow-y: auto;
  border-radius: 8px;
  background-color: rgba(255, 255, 255, 0.95); /* Fundo branco semi-transparente para o card */
  color: #333; /* Texto dentro do card escuro */
  box-shadow: 0 6px 12px rgba(0, 0, 0, 0.1);
}

.cenario-card .card-header {
  font-size: 1rem;
  padding: 0.75rem 1rem; /* Mais padding */
  letter-spacing: 0.5px;
  background-color: var(--primary-green) !important; /* Header do card com o verde primário */
  color: #ffffff !important;
  border-bottom: 1px solid rgba(0, 0, 0, 0.05);
  display: flex; /* Garante alinhamento da imagem */
  align-items: center;
}
.cenario-card .card-header img {
    height: 25px; /* Tamanho da logo ajustado */
    margin-right: 10px;
    filter: brightness(0) invert(1); /* Deixa a logo branca para combinar com o texto */
}

/* Tabelas */
.cenario-card table {
  width: 100%;
  margin-bottom: 0.8rem;
  font-size: 0.9rem; /* Fonte um pouco menor nas tabelas */
}

.cenario-card table td {
  padding: 0.4rem;
  vertical-align: middle;
  text-align: center;
  border-color: #e9ecef; /* Borda mais clara */
}

/* Colunas */
.cenario-card table td:first-child {
  width: 25%; /* Ajuste na largura da primeira coluna */
  font-weight: 500;
  text-align: left;
  white-space: nowrap;
}
.cenario-card table td:nth-child(2) {
  width: 45%;
}
.cenario-card table td:nth-child(3) {
  width: 30%;
  text-align: center;
}

/* Regra específica e com maior especificidade para a tabela 'Receita X Despesa' */
.cenario-card .table-receita-despesa td:first-child {
    white-space: normal; /* Permite a quebra de linha apenas nesta tabela */
}

/* Headers de seção dentro do card */
.cenario-card h6 {
  color: #555; /* Cor para os títulos de seção */
  border-bottom: 1px solid #eee;
  padding-bottom: 0.4rem;
  margin-top: 1.5rem;
  margin-bottom: 0.8rem;
}

/* Inputs */
input, select {
  font-size: 0.8rem;
  padding: 0.25rem 0.4rem;
  width: 100%;
  box-sizing: border-box;
}

/* Cores dinâmicas */
.resultado-danger {
  color: #dc3545 !important;
  font-weight: bold;
}
.resultado-success {
  color: var(--primary-green) !important; /* Verde primário para resultados positivos */
  font-weight: bold;
}
/* Altera o bg-red e bg-green para as novas cores */
.bg-red td {
  background-color: #dc3545 !important; /* Vermelho padrão Bootstrap */
  color: #fff !important;
}
.bg-green td {
  background-color: var(--primary-green) !important; /* Verde primário */
  color: #fff !important;
}

input.form-control {
  background-color: #e9f5ff !important; /* Fundo azul claro para inputs */
  border-color: #cce5ff;
}

/* Novos estilos para tabelas secundárias/de resultados */
.table-secondary {
  background-color: #f8f9fa !important;
  color: #333 !important;
}
.table-primary {
  background-color: #e7f2ff !important;
  color: #333 !important;
}
.table-info {
  background-color: #d1ecf1 !important;
  color: #333 !important;
}

/* Estilo para o switch/checkbox */
.form-check-input {
    cursor: pointer;
}
.form-switch {
    padding-left: 2.8em; /* Ajuste para alinhar melhor */
}

  </style>
</head>
<body>

<div class="header-controls">
  <div class="header-title">
    <h4>Simulador de Cenários</h4>
  </div>
  <div class="header-actions">
    <div class="profile-selector">
      <label for="cenarioSelect" class="fw-bold mb-0 small">Escolher Perfil:</label>
      <select id="cenarioSelect" class="form-select form-select-sm">
        <option value="">-- Selecione um perfil --</option>
        <option value="xinguara_tradicional">Xinguara (Preço Médio Tradicional)</option>
        <option value="altamira_tradicional">Altamira (Preço Médio Tradicional)</option>
      </select>
    </div>
    <div class="action-buttons">
        <button class="btn btn-sm btn-primary d-flex align-items-center" onclick="carregarServidor()">
          🔄 <span class="ms-1">Carregar</span>
        </button>
        <button id="btnSalvar" class="btn btn-sm btn-dark d-flex align-items-center" onclick="salvarServidor()">
          💾 <span class="ms-1">Salvar</span>
        </button>
    </div>
  </div>
</div>


<div class="container-fluid my-3 cenarios-container">
  <div class="row g-3">

    <div class="col-md-4">
      <div class="card shadow-sm cenario-card">
<div class="card-header d-flex align-items-center fw-bold bg-card">
  <img src="img/logo.png" alt="Logo">
  Cenário - Boi <span id="perfilNomeBoi" class="ms-2"></span>
</div>

        <div class="card-body">

          <table class="table table-bordered table-sm text-center align-middle">
            <tbody>
              <tr><td>Tipo de Animal</td><td colspan="2">Boi - Macho</td></tr>
              <tr>
                <td>Tipo Veículo</td>
                <td colspan="2">
                  <select id="tipoVeiculo" class="form-select form-select-sm">
                    <option>Truck</option>
                    <option>Julieta</option>
                    <option>Carreta 2A</option>
                  </select>
                </td>
              </tr>
              <tr><td>Faixa Raio Kilometragem</td><td colspan="2"><input type="text" id="faixaKm" class="form-control form-control-sm text-end" value="2000"></td></tr>
              <tr><td>Custo Frete por @</td><td colspan="2"><input type="text" id="fretePorArroba" class="form-control form-control-sm text-end" value="5" step="0.01"></td></tr>
            </tbody>
          </table>

          <h6 class="text-secondary">Dados da Compra Matéria Prima</h6>
          <table class="table table-bordered table-sm text-center align-middle">
            <tbody>
              <tr><td>Qtde</td><td colspan="2"><input type="text" id="qtde" class="form-control form-control-sm text-end" value="1"></td></tr>
              <tr><td>Média @</td><td colspan="2"><input type="text" id="mediaArroba" class="form-control form-control-sm text-end" value="19"></td></tr>
              <tr><td>Média Kg</td><td colspan="2" id="mediaKg">285,00</td></tr>
              <tr><td>Qtde Peso</td><td colspan="2" id="qtdePeso">285,00</td></tr>
              <tr><td>Qtde @</td><td colspan="2" id="qtdeArroba">19,00</td></tr>
              <tr class="fw-bold bg-green"><td>R$ @</td><td colspan="2"><input type="text" id="precoArroba" class="form-control form-control-sm text-end" value="290"></td></tr>

              <tr>
                <td>Custo Financeiro</td>
                <td>
                  <div class="input-group input-group-sm">
                    <input type="text" id="custoFinanceiroPct" class="form-control text-end" value="1.6" step="0.1">
                    <span class="input-group-text">%</span>
                  </div>
                </td>
                <td id="custoFinanceiroVal">R$ 4,64</td>
              </tr>

              <tr><td>Valor Compra</td><td colspan="2" id="valorCompra">R$ 5.598,16</td></tr>
              <tr>
                <td>Comissão</td>
                <td>
                  <select id="comissaoOpcao" class="form-select form-select-sm">
                    <option value="sim">Sim</option>
                    <option value="nao">Não</option>
                  </select>
                </td>
                <td id="comissaoVal">R$ 29,00</td>
              </tr>
              <tr><td>Frete</td><td colspan="2" id="freteTotal">R$ 95,00</td></tr>

              <tr>
                <td>Índice</td>
                <td>
                  <div class="input-group input-group-sm">
                    <input type="text" id="indicePct" class="form-control text-end" value="2.00" step="0.1">
                    <span class="input-group-text">%</span>
                  </div>
                </td>
                <td id="indiceVal">-R$ 110,20</td>
              </tr>

              <tr>
                <td>Quebra de Frio</td>
                <td>
                  <div class="input-group input-group-sm">
                    <input type="text" id="quebraPct" class="form-control text-end" value="0.30" step="0.01">
                    <span class="input-group-text">%</span>
                  </div>
                </td>
                <td id="quebraVal">R$ 16,53</td>
              </tr>

              <tr>
                <td>C. Produção por Cab</td>
                <td><input type="text" disabled id="custoProducaoUnit" class="form-control form-control-sm text-end" value="0.96" step="0.01"></td>
                <td id="custoProducaoTotal">R$ 273,04</td>
              </tr>

              <tr class="fw-bold"><td>C. Total Compra + Q.Frio</td><td colspan="2" id="custoTotalCompra">R$ 5.901,53</td></tr>
            </tbody>
          </table>

<table class="table table-bordered table-sm text-center align-middle">
  <tbody>
    <tr class="fw-bold bg-red">
      <td>Custo Preço por Arroba</td>
      <td colspan="2" id="custoPorArroba">R$ 310,61</td>
    </tr>
    <tr class="fw-bold bg-red">
      <td>Custo Preço por Kg</td>
      <td colspan="2" id="custoPorKg">R$ 20,71</td>
    </tr>
  </tbody>
</table>

          <h6 class="text-secondary">Receita X Despesa</h6>
          <table class="table table-bordered table-sm text-center align-middle table-receita-despesa">
            <tbody>
              <tr class="fw-bold bg-green"><td>Preço Venda</td><td><input type="text" id="precoVenda" class="form-control form-control-sm text-end" value="19.50" step="0.01"></td><td></td></tr>
              <tr><td>Contrib. Miúdos/Subprodutos</td><td><input type="text" disabled id="contribMiudos" class="form-control form-control-sm text-end" value="2.47" step="0.01"></td><td></td></tr>
              <tr class="fw-bold table-secondary"><td>Total Receita</td><td></td><td id="totalReceita">21,97</td></tr>

              <tr>
                <td>Comissão S/ Vendas</td>
                <td class="text-end">
                  <div class="d-flex align-items-center justify-content-end">
                    <div class="form-check form-switch me-2">
                      <input class="form-check-input" type="checkbox" id="comissaoVendaOpcao" checked>
                    </div>
                    <input type="text" id="comissaoVendaPct"
                           class="form-control form-control-sm text-end"
                           style="max-width:80px;" value="0.50" step="0.01">
                    <span class="ms-2 small text-muted">%</span>
                  </div>
                </td>
                <td id="comissaoVendaVal">-R$ 0,10</td>
              </tr>

              <tr>
                <td>Imposto</td>
                <td class="text-end">
                  <div class="d-flex align-items-center justify-content-end">
                    <div class="form-check form-switch me-2">
                      <input class="form-check-input" type="checkbox" id="impostoOpcao" checked>
                    </div>
                    <input type="text" id="impostoPct"
                           class="form-control form-control-sm text-end"
                           style="max-width:80px;" value="1.80" step="0.01">
                    <span class="ms-2 small text-muted">%</span>
                  </div>
                </td>
                <td id="impostoVal">-R$ 0,35</td>
              </tr>

              <tr>
                <td>Frete Venda Carne</td>
                <td class="text-end">
                  <div class="d-flex align-items-center justify-content-end">
                    <div class="form-check form-switch me-2">
                      <input class="form-check-input" type="checkbox" id="freteVendaCarneOpcao" checked>
                    </div>
                    <span class="me-1 small text-muted">R$</span>
                    <input type="text" id="freteVendaCarneInput"
                           class="form-control form-control-sm text-end"
                           style="max-width:80px;" value="0.80" step="0.01">
                  </div>
                </td>
                <td id="freteVendaCarneVal">-R$ 0,80</td>
              </tr>

              <tr><td>Custo Compra Kg</td><td colspan="2" id="custoCompraKg">-R$ 20,71</td></tr>
              <tr class="fw-bold table-secondary"><td>T. Geral Custo M.Prima + P.</td><td colspan="2" id="totalGeralCusto">-21,96</td></tr>
            </tbody>
          </table>

          <h6 class="text-secondary">Resultado</h6>
          <table class="table table-bordered table-sm text-center align-middle">
            <tbody class="fw-bold table-secondary">
              <tr><td>Resultado / Kg</td><td colspan="2" id="resultadoKg">R$ 0,01</td></tr>
              <tr><td>Resultado / Cabeça</td><td colspan="2" id="resultadoCabeca">R$ 3,54</td></tr>
              <tr class="fw-bold"><td>Resultado %</td><td colspan="2" id="resultadoPct">0,06%</td></tr>
            </tbody>
          </table>

        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card shadow-sm cenario-card">
<div class="card-header d-flex align-items-center bg-card fw-bold">
  <img src="img/logo.png" alt="Logo">
  Cenário - Vaca  <span id="perfilNomeVaca" class="ms-2"></span>
</div>

        <div class="card-body">

          <table class="table table-bordered table-sm text-center align-middle">
            <tbody>
              <tr><td>Tipo de Animal</td><td colspan="2">Vaca - Fêmea</td></tr>
              <tr>
                <td>Tipo Veículo</td>
                <td colspan="2">
                  <select id="tipoVeiculo2" class="form-select form-select-sm">
                    <option>Truck</option>
                    <option>Julieta</option>
                    <option>Carreta 2A</option>
                  </select>
                </td>
              </tr>
              <tr><td>Faixa Raio Kilometragem</td><td colspan="2"><input type="text" id="faixaKm2" class="form-control form-control-sm text-end" value="2000"></td></tr>
              <tr><td>Custo Frete por @</td><td colspan="2"><input type="text" id="fretePorArroba2" class="form-control form-control-sm text-end" value="14" step="0.01"></td></tr>
            </tbody>
          </table>

          <h6 class="text-secondary">Dados da Compra Matéria Prima</h6>
          <table class="table table-bordered table-sm text-center align-middle">
            <tbody>
              <tr><td>Qtde</td><td colspan="2"><input type="text" id="qtde2" class="form-control form-control-sm text-end" value="1.00"></td></tr>
              <tr><td>Média @</td><td colspan="2"><input type="text" id="mediaArroba2" class="form-control form-control-sm text-end" value="14.00"></td></tr>
              <tr><td>Média Kg</td><td colspan="2" id="mediaKg2">210.00</td></tr>
              <tr><td>Qtde Peso</td><td colspan="2" id="qtdePeso2">210.00</td></tr>
              <tr><td>Qtde @</td><td colspan="2" id="qtdeArroba2">14.00</td></tr>
              <tr class="fw-bold bg-green"><td>R$ @</td><td colspan="2"><input type="text" id="precoArroba2" class="form-control form-control-sm text-end" value="260.00"></td></tr>

              <tr>
                <td>Custo Financeiro</td>
                <td>
                  <div class="input-group input-group-sm">
                    <input type="text" id="custoFinanceiroPct2" class="form-control text-end" value="1.60" step="0.1">
                    <span class="input-group-text">%</span>
                  </div>
                </td>
                <td id="custoFinanceiroVal2">R$4,16</td>
              </tr>

              <tr><td>Valor Compra</td><td colspan="2" id="valorCompra2">R$3.698,24</td></tr>
              <tr>
                <td>Comissão</td>
                <td>
                  <select id="comissaoOpcao2" class="form-select form-select-sm">
                    <option value="sim" selected>Sim</option>
                    <option value="nao">Não</option>
                  </select>
                </td>
                <td id="comissaoVal2">R$26,00</td>
              </tr>
              <tr><td>Frete</td><td colspan="2" id="freteTotal2">R$196,00</td></tr>

              <tr>
                <td>Índice</td>
                <td>
                  <div class="input-group input-group-sm">
                    <input type="text" id="indicePct2" class="form-control text-end" value="2.00" step="0.1">
                    <span class="input-group-text">%</span>
                  </div>
                </td>
                <td id="indiceVal2">-R$72,80</td>
              </tr>

              <tr>
                <td>Quebra de Frio</td>
                <td>
                  <div class="input-group input-group-sm">
                    <input type="text" id="quebraPct2" class="form-control text-end" value="0.30" step="0.01">
                    <span class="input-group-text">%</span>
                  </div>
                </td>
                <td id="quebraVal2">R$10,92</td>
              </tr>

              <tr class="fw-bold">
                <td>C. Produção por Cab</td>
                <td><input type="text" disabled id="custoProducaoUnit2" class="form-control form-control-sm text-end" value="0.96" step="0.01"></td>
                <td id="custoProducaoTotal2">R$201,19</td>
              </tr>

              <tr class="fw-bold"><td>C. Total Compra + Q.Frio</td><td colspan="2" id="custoTotalCompra2">R$4.059,55</td></tr>
            </tbody>
          </table>

          <table class="table table-bordered table-sm text-center align-middle">
            <tbody>
              <tr class="fw-bold bg-red"><td>Custo Preço por Arroba</td><td colspan="2" id="custoPorArroba2">R$289,97</td></tr>
              <tr class="fw-bold bg-red"><td>Custo Preço por Kg</td><td colspan="2" id="custoPorKg2">R$19,33</td></tr>
            </tbody>
          </table>

          <h6 class="text-secondary">Receita X Despesa</h6>
          <table class="table table-bordered table-sm text-center align-middle table-receita-despesa">
            <tbody>
              <tr class="fw-bold bg-green"><td>Preço Venda</td><td><input type="text" id="precoVenda2" class="form-control form-control-sm text-end" value="20.00" step="0.01"></td><td></td></tr>
              <tr><td>Contrib. Miúdos/Subprodutos</td><td><input type="text" disabled id="contribMiudos2" class="form-control form-control-sm text-end" value="2.47" step="0.01"></td><td></td></tr>
              <tr class="fw-bold table-secondary"><td>Total Receita</td><td></td><td id="totalReceita2">22,47</td></tr>

              <tr>
                <td>Comissão S/ Vendas</td>
                <td class="text-end">
                  <div class="d-flex align-items-center justify-content-end">
                    <div class="form-check form-switch me-2">
                      <input class="form-check-input" type="checkbox" id="comissaoVendaOpcao2" checked>
                    </div>
                    <input type="text" id="comissaoVendaPct2"
                           class="form-control form-control-sm text-end"
                           style="max-width:80px;" value="0.50" step="0.01">
                    <span class="ms-2 small text-muted">%</span>
                  </div>
                </td>
                <td id="comissaoVendaVal2">-R$0,10</td>
              </tr>

              <tr>
                <td>Imposto</td>
                <td class="text-end">
                  <div class="d-flex align-items-center justify-content-end">
                    <div class="form-check form-switch me-2">
                      <input class="form-check-input" type="checkbox" id="impostoOpcao2" checked>
                    </div>
                    <input type="text" id="impostoPct2"
                           class="form-control form-control-sm text-end"
                           style="max-width:80px;" value="1.80" step="0.01">
                    <span class="ms-2 small text-muted">%</span>
                  </div>
                </td>
                <td id="impostoVal2">-R$0,36</td>
              </tr>

              <tr>
                <td>Frete Venda Carne</td>
                <td class="text-end">
                  <div class="d-flex align-items-center justify-content-end">
                     <div class="form-check form-switch me-2">
                      <input class="form-check-input" type="checkbox" id="freteVendaCarneOpcao2" checked>
                    </div>
                    <span class="me-1 small text-muted">R$</span>
                    <input type="text" id="freteVendaCarneInput2"
                           class="form-control form-control-sm text-end"
                           style="max-width:80px;" value="0.80" step="0.01">
                  </div>
                </td>
                <td id="freteVendaCarneVal2">-R$0,80</td>
              </tr>

              <tr><td>Custo Compra Kg</td><td colspan="2" id="custoCompraKg2">-R$19,33</td></tr>
              <tr class="fw-bold table-secondary"><td>T. Geral Custo M.Prima + P.</td><td colspan="2" id="totalGeralCusto2">-20,59</td></tr>
            </tbody>
          </table>

          <h6 class="text-secondary">Resultado</h6>
          <table class="table table-bordered table-sm text-center align-middle">
           <tbody class="fw-bold table-secondary">
              <tr><td>Resultado / Kg</td><td colspan="2" id="resultadoKg2">R$1,88</td></tr>
              <tr><td>Resultado / Cabeça</td><td colspan="2" id="resultadoCabeca2">R$394,14</td></tr>
              <tr class="fw-bold"><td>Resultado %</td><td colspan="2" id="resultadoPct2">8,35%</td></tr>
            </tbody>
          </table>

        </div>
      </div>
    </div>
<div class="col-md-4">
  <div class="card shadow-sm cenario-card">
<div class="card-header d-flex align-items-center bg-card fw-bold" style="font-size:13px">
  <img src="img/logo.png" alt="Logo">
  Composição Preço Venda <span id="perfilNomeComposicao" class="ms-2"></span>
</div>

    <div class="card-body" style="font-size: 0.75rem;"> <h6 class="text-center fw-bold">Composição Preço Venda - Boi</h6>
      <table class="table table-bordered table-sm text-center align-middle mb-2">
        <thead class="table-secondary">
          <tr>
            <th>Descrição</th><th>%</th><th>R$</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>Traseiro Boi</td>
            <td><input type="text" id="boiPct1" class="form-control form-control-sm text-end" value="46" step="0.01"></td>
            <td><input type="text" id="boiVal1" class="form-control form-control-sm text-end" value="20.00" step="0.01"></td>
          </tr>
          <tr>
            <td>Dianteiro Boi</td>
            <td><input type="text" id="boiPct2" class="form-control form-control-sm text-end" value="42" step="0.01"></td>
            <td><input type="text" id="boiVal2" class="form-control form-control-sm text-end" value="19.63" step="0.01"></td>
          </tr>
          <tr>
            <td>P. Agulha Boi</td>
            <td><input type="text" id="boiPct3" class="form-control form-control-sm text-end" value="12" step="0.01"></td>
            <td><input type="text" id="boiVal3" class="form-control form-control-sm text-end" value="17.50" step="0.01"></td>
          </tr>
          <tr class="fw-bold table-secondary">
            <td>Total</td>
            <td id="boiPctTotal">100%</td>
            <td id="boiValTotal">19.54</td>
          </tr>
        </tbody>
      </table>
<h6 class="text-center fw-bold mt-3">Resultado Boi</h6>
<table class="table table-bordered table-sm text-center align-middle mb-2">
  <tbody>
    <tr><td>2 TR C/ OSSO</td><td id="boiTR">0</td></tr>
    <tr>
      <td>Quebra</td>
      <td>
        <input type="text" id="boiQuebra" class="form-control form-control-sm text-end" value="25" step="0.1"> %
      </td>
    </tr>
    <tr><td>Total KG Desossado</td><td id="boiTRDesossado">0</td></tr>
    <tr>
      <td>Rendimento Desossa</td>
      <td><input type="text" id="boiRendimento" class="form-control form-control-sm text-end" value="0.75" step="0.01"></td>
    </tr>
    <tr>
      <td>Custo Desossa</td>
      <td><input type="text" id="boiCustoDesossa" class="form-control form-control-sm text-end" value="1.60" step="0.01"></td>
    </tr>
    <tr>
      <td>Venda Desossado TR</td>
      <td><input type="text" id="boiVendaTR" class="form-control form-control-sm text-end" value="32.78" step="0.01"></td>
    </tr>
    <tr><td>Soma Desossas</td><td id="boiSoma">0</td></tr>
    <tr class="fw-bold table-primary"><td>Resultado</td><td id="boiResultado">0</td></tr>
    <tr class="fw-bold table-info"><td>Valor por Cabeça</td><td id="boiValorCabeca">0</td></tr>
  </tbody>
</table>
      <h6 class="text-center fw-bold">Composição Preço Venda - Vaca</h6>
      <table class="table table-bordered table-sm text-center align-middle">
        <thead class="table-secondary">
          <tr>
            <th>Descrição</th><th>%</th><th>R$</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>Traseiro Vaca</td>
            <td><input type="text" id="vacaPct1" class="form-control form-control-sm text-end" value="48" step="0.01"></td>
            <td><input type="text" id="vacaVal1" class="form-control form-control-sm text-end" value="19.80" step="0.01"></td>
          </tr>
          <tr>
            <td>Dianteiro Vaca</td>
            <td><input type="text" id="vacaPct2" class="form-control form-control-sm text-end" value="40" step="0.01"></td>
            <td><input type="text" id="vacaVal2" class="form-control form-control-sm text-end" value="18.50" step="0.01"></td>
          </tr>
          <tr>
            <td>P. Agulha Vaca</td>
            <td><input type="text" id="vacaPct3" class="form-control form-control-sm text-end" value="12" step="0.01"></td>
            <td><input type="text" id="vacaVal3" class="form-control form-control-sm text-end" value="17.20" step="0.01"></td>
          </tr>
          <tr class="fw-bold table-secondary">
            <td>Total</td>
            <td id="vacaPctTotal">100%</td>
            <td id="vacaValTotal">18.95</td>
          </tr>
        </tbody>
      </table>


<h6 class="text-center fw-bold mt-3">Resultado Vaca</h6>
<table class="table table-bordered table-sm text-center align-middle">
  <tbody>
    <tr><td>2 TR C/ OSSO</td><td id="vacaTR">0</td></tr>
    <tr>
<td>Quebra %</td>
<td>
  <div class="input-group input-group-sm">
    <input type="text" id="vacaQuebra" class="form-control text-end" value="25" style = "width:60%" step="0.1">
    <span class="input-group-text">%</span>
  </div>
</td>

    </tr>
    <tr><td>Total KG Desossado</td><td id="vacaTRDesossado">0</td></tr>
    <tr>
      <td>Rendimento Desossa</td>
      <td><input type="text" id="vacaRendimento" class="form-control form-control-sm text-end" value="0.75" step="0.01"></td>
    </tr>
    <tr>
      <td>Custo Desossa</td>
      <td><input type="text" id="vacaCustoDesossa" class="form-control form-control-sm text-end" value="1.60" step="0.01"></td>
    </tr>
    <tr>
      <td>Venda Desossado TR</td>
      <td><input type="text" id="vacaVendaTR" class="form-control form-control-sm text-end" value="32.78" step="0.01"></td>
    </tr>
    <tr><td>Soma Desossas</td><td id="vacaSoma">0</td></tr>
    <tr class="fw-bold table-primary"><td>Resultado</td><td id="vacaResultado">0</td></tr>
    <tr class="fw-bold table-info"><td>Valor por Cabeça</td><td id="vacaValorCabeca">0</td></tr>
  </tbody>
</table>

    </div>
  </div>
</div>



  </div>
</div>

<script>
// ===================== Helpers =====================
function parseFlex(v) {
  if (v == null) return NaN;
  v = String(v).trim().replace(/\s/g, "");
  const temVirg = v.includes(",");
  const temPonto = v.includes(".");
  if (temVirg && temPonto) {
    // Padrão pt-BR: ponto milhar, vírgula decimal
    v = v.replace(/\./g, "").replace(",", ".");
  } else if (temVirg) {
    v = v.replace(",", ".");
  }
  return parseFloat(v);
}
function toBR2(num) {
  return Number(num).toFixed(2).replace(".", ",");
}
// Lê valor numérico de um input por id (aceita , e .)
const val = (id) => {
  const el = document.getElementById(id);
  const n = parseFlex(el ? el.value : "");
  return isNaN(n) ? 0 : n;
};

// ===================== Navegação + Limpar + Formatar (CORRIGIDO) =====================
document.querySelectorAll("input, select").forEach((el, index, list) => {
  let digitou = false;

  el.addEventListener("focus", () => { digitou = false; });

  el.addEventListener("keydown", function (e) {
    // Navegação
    if (e.key === "Enter" || e.key === "ArrowDown") {
      e.preventDefault();
      let nextIndex = index + 1;
      // Procura o próximo elemento que NÃO está desabilitado
      while(nextIndex < list.length && list[nextIndex].disabled) {
        nextIndex++;
      }
      if (nextIndex < list.length) {
        list[nextIndex].focus();
      }
      return;
    }
    if (e.key === "ArrowUp") {
      e.preventDefault();
      let prevIndex = index - 1;
      // Procura o elemento anterior que NÃO está desabilitado
      while(prevIndex >= 0 && list[prevIndex].disabled) {
        prevIndex--;
      }
      if (prevIndex >= 0) {
        list[prevIndex].focus();
      }
      return;
    }
    // Limpa na primeira tecla "real" digitada
    if (!digitou && e.key.length === 1 && el.type === 'text' && !el.disabled) {
      this.value = "";
      digitou = true;
    }
  });

  // Formatar ao sair do campo (apenas inputs editáveis)
  if (el.tagName.toLowerCase() === "input" && el.classList.contains("form-control")) {
    el.addEventListener("blur", function () {
      const n = parseFlex(this.value);
      if (!isNaN(n)) {
        this.value = toBR2(n);
        if (typeof calcular === "function") calcular();
      } else {
        this.value = "";
      }
    });
  }
});

// ===================== Cenário helpers =====================
function getCenarioAtual() {
  return document.getElementById("cenarioSelect").value;
}

// ===================== Salvar / Carregar =====================
async function salvarServidor() {
  const cenario = getCenarioAtual();
  if (!cenario) {
    alert("⚠️ Por favor, selecione um cenário para salvar.");
    return;
  }
  let dados = { cenario };

  document.querySelectorAll("input, select").forEach(el => {
    if (el.type === 'checkbox') {
        dados[el.id] = el.checked;
    } else {
        dados[el.id] = el.value;
    }
  });

  await fetch("salvar.php", {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify(dados)
  });

  alert("✅ Dados salvos no cenário: " + cenario);
}

async function carregarServidor() {
  const cenario = getCenarioAtual();
    // 🔒 Se não escolher cenário, bloqueia
  if (!cenario) {
    alert("⚠️ Por favor, selecione um cenário antes de carregar.");
    return;
  }
  const resp = await fetch("carregar.php?cenario=" + cenario);
  const dados = await resp.json();

  Object.keys(dados).forEach(id => {
    let el = document.getElementById(id);
    if (el) {
        if (el.type === 'checkbox') {
            // Converte string 'true'/'false' ou booleano para o estado do checkbox
            el.checked = (dados[id] === true || String(dados[id]).toLowerCase() === 'true');
        } else {
            el.value = dados[id];
        }
    }
  });

  // Normaliza formatação dos inputs carregados
  document.querySelectorAll("input.form-control").forEach(el => {
    const n = parseFlex(el.value);
    if (!isNaN(n)) el.value = toBR2(n);
  });

  // Exibir cenários e botão salvar
  document.querySelector(".cenarios-container").style.display = "block";
  document.getElementById("btnSalvar").style.display = "inline-flex";

  // 👉 Atualizar o nome do perfil nos headers
  const nomePerfil = "(" + cenario.charAt(0).toUpperCase() + cenario.slice(1) + ")";
  if (document.getElementById("perfilNomeBoi"))
    document.getElementById("perfilNomeBoi").innerText = nomePerfil;
  if (document.getElementById("perfilNomeVaca"))
    document.getElementById("perfilNomeVaca").innerText = nomePerfil;
  if (document.getElementById("perfilNomeComposicao"))
    document.getElementById("perfilNomeComposicao").innerText = nomePerfil;

  calcular();
}



// ===================== UI Helpers =====================
function formatarBRL(valor) {
  return valor.toLocaleString("pt-BR", { style: "currency", currency: "BRL" });
}

function aplicarValor(id, valor, moeda = true, casas = 2) {
  const el = document.getElementById(id);
  if (!el) return;
  el.innerText = moeda ? formatarBRL(valor) : Number(valor).toFixed(casas).replace('.', ',');
  el.classList.remove("resultado-danger", "resultado-success");
  if (valor < 0) el.classList.add("resultado-danger");
}

// ===================== Lógica de Cálculo Refatorada =====================

/**
 * Função centralizada que calcula um cenário (Boi ou Vaca).
 * @param {string} prefixo - O prefixo para os IDs dos elementos ('', '2', etc.).
 * @returns {object} - Um objeto contendo resultados chave para outros cálculos.
 */
function calcularCenario(prefixo) {
  // Busca os valores dinamicamente usando o prefixo
  const qtde = val(`qtde${prefixo}`);
  const mediaArroba = val(`mediaArroba${prefixo}`);
  const precoArroba = val(`precoArroba${prefixo}`);
  const fretePorArroba = val(`fretePorArroba${prefixo}`);
  const custoPct = val(`custoFinanceiroPct${prefixo}`);
  const comissaoOpcao = document.getElementById(`comissaoOpcao${prefixo}`).value;
  const precoVenda = val(`precoVenda${prefixo}`);
  const contribMiudos = val(`contribMiudos${prefixo}`);
  const comissaoVendaPct = val(`comissaoVendaPct${prefixo}`);
  const impostoPct = val(`impostoPct${prefixo}`);
  const indicePct = val(`indicePct${prefixo}`);
  const quebraPct = val(`quebraPct${prefixo}`);
  const custoProducaoUnit = val(`custoProducaoUnit${prefixo}`);
  
  // Verifica o estado dos novos checkboxes (default para true se não existir)
  const comissaoVendaOpcao = document.getElementById(`comissaoVendaOpcao${prefixo}`)?.checked ?? true;
  const impostoOpcao = document.getElementById(`impostoOpcao${prefixo}`)?.checked ?? true;
  const freteVendaCarneOpcao = document.getElementById(`freteVendaCarneOpcao${prefixo}`)?.checked ?? true;

  // Cálculos
  const mediaKg = mediaArroba * 15;
  const qtdePeso = qtde * mediaKg;
  const qtdeArroba = qtde * mediaArroba;
  const custoFinanceiroVal = precoArroba * (custoPct / 100);
  const valorCompra = qtdeArroba * (precoArroba + custoFinanceiroVal);
  const comissaoVal = (comissaoOpcao === "sim") ? (precoArroba * 0.10) * qtde : 0;
  const freteTotal = qtdeArroba * fretePorArroba;
  const indiceVal = -(qtdeArroba * (indicePct / 100) * precoArroba);
  const quebraVal = (qtdeArroba * precoArroba) * (quebraPct / 100);
  const custoProducaoTotal = custoProducaoUnit * qtdePeso;
  const custoTotalCompra = valorCompra + comissaoVal + freteTotal + indiceVal + quebraVal + custoProducaoTotal;
  const custoPorArroba = qtdeArroba > 0 ? (custoTotalCompra / qtdeArroba) : 0;
  const custoPorKg = custoPorArroba / 15;
  const totalReceita = precoVenda + contribMiudos;
  
  // Aplica a lógica dos checkboxes
  const comissaoVenda = comissaoVendaOpcao ? (precoVenda * (comissaoVendaPct / 100)) : 0;
  const imposto = impostoOpcao ? (precoVenda * (impostoPct / 100)) : 0;
  const freteVendaCarne = freteVendaCarneOpcao ? val(`freteVendaCarneInput${prefixo}`) : 0;
  
  const custoCompraKg = -custoPorKg;
  const totalGeralCusto = -custoPorKg - freteVendaCarne - imposto - comissaoVenda;
  const resultadoKg = totalReceita + totalGeralCusto;
  const resultadoCabeca = resultadoKg * qtdePeso;
  const resultadoPct = custoPorKg > 0 ? (resultadoKg / custoPorKg) * 100 : 0;

  // Aplica os valores na interface
  aplicarValor(`mediaKg${prefixo}`, mediaKg, false);
  aplicarValor(`qtdePeso${prefixo}`, qtdePeso, false);
  aplicarValor(`qtdeArroba${prefixo}`, qtdeArroba, false);
  aplicarValor(`custoFinanceiroVal${prefixo}`, custoFinanceiroVal);
  aplicarValor(`valorCompra${prefixo}`, valorCompra);
  aplicarValor(`comissaoVal${prefixo}`, comissaoVal);
  aplicarValor(`freteTotal${prefixo}`, freteTotal);
  aplicarValor(`indiceVal${prefixo}`, indiceVal);
  aplicarValor(`quebraVal${prefixo}`, quebraVal);
  aplicarValor(`custoProducaoTotal${prefixo}`, custoProducaoTotal);
  aplicarValor(`custoTotalCompra${prefixo}`, custoTotalCompra);
  aplicarValor(`custoPorArroba${prefixo}`, custoPorArroba);
  aplicarValor(`custoPorKg${prefixo}`, custoPorKg);
  document.getElementById(`totalReceita${prefixo}`).innerText = toBR2(totalReceita);
  aplicarValor(`comissaoVendaVal${prefixo}`, -comissaoVenda);
  aplicarValor(`impostoVal${prefixo}`, -imposto);
  aplicarValor(`freteVendaCarneVal${prefixo}`, -freteVendaCarne);
  aplicarValor(`custoCompraKg${prefixo}`, custoCompraKg);
  document.getElementById(`totalGeralCusto${prefixo}`).innerText = toBR2(totalGeralCusto);
  aplicarValor(`resultadoKg${prefixo}`, resultadoKg);
  aplicarValor(`resultadoCabeca${prefixo}`, resultadoCabeca);

  const elPct = document.getElementById(`resultadoPct${prefixo}`);
  elPct.classList.remove("resultado-danger", "resultado-success");
  elPct.innerText = resultadoPct.toFixed(2).replace('.', ',') + "%";
  elPct.classList.add(resultadoPct < 0 ? "resultado-danger" : "resultado-success");
  
  // Retorna valores chave para serem usados em outros cálculos
  return { mediaKg: mediaKg };
}

/**
 * Função principal que orquestra todos os cálculos da página.
 */
function calcular() {
  // Evita erros caso os cenários não estejam visíveis
  if (document.querySelector(".cenarios-container").style.display === 'none') return;
    
  // Calcula os cenários 1 (Boi) e 2 (Vaca) de forma independente
  const resultadosBoi = calcularCenario('');
  const resultadosVaca = calcularCenario('2');

  // ===== CENÁRIO 3 (COMPOSIÇÃO PREÇO VENDA / DESOSSA) =====
  
  // Composição Preço Venda - BOI
  let boiPct1 = val("boiPct1");
  let boiPct2 = val("boiPct2");
  let boiPct3 = val("boiPct3");
  let boiVal1 = val("boiVal1");
  let boiVal2 = val("boiVal2");
  let boiVal3 = val("boiVal3");
  let boiPctTotal = boiPct1 + boiPct2 + boiPct3;
  let boiValTotal = (boiPct1 * boiVal1 + boiPct2 * boiVal2 + boiPct3 * boiVal3) / (boiPctTotal || 1);
  document.getElementById("boiPctTotal").innerText = toBR2(boiPctTotal).replace(",00", "") + "%";
  document.getElementById("boiValTotal").innerText = toBR2(boiValTotal);

  // Resultado Desossa - BOI (usa o resultado do calculoCenario)
  let mediaKgBoi = resultadosBoi.mediaKg;
  let boiTR = mediaKgBoi * (boiPct1 / 100);
  let boiQuebra = val("boiQuebra") / 100;
  let boiTRDesossado = boiTR * (1 - boiQuebra);
  let boiRendimento = val("boiRendimento");
  let boiCustoDesossa = val("boiCustoDesossa");
  let boiVendaTR = val("boiVendaTR");
  let boiSoma = (boiVal1 / (boiRendimento || 1)) + boiCustoDesossa;
  let boiResultado = boiVendaTR - boiSoma;
  let boiValorCabeca = boiResultado * boiTRDesossado;
  document.getElementById("boiTR").innerText = toBR2(boiTR);
  document.getElementById("boiTRDesossado").innerText = toBR2(boiTRDesossado);
  document.getElementById("boiSoma").innerText = toBR2(boiSoma);
  document.getElementById("boiResultado").innerText = toBR2(boiResultado);
  aplicarValor("boiValorCabeca", boiValorCabeca);

  // Composição Preço Venda - VACA
  let vacaPct1 = val("vacaPct1");
  let vacaPct2 = val("vacaPct2");
  let vacaPct3 = val("vacaPct3");
  let vacaVal1 = val("vacaVal1");
  let vacaVal2 = val("vacaVal2");
  let vacaVal3 = val("vacaVal3");
  let vacaPctTotal = vacaPct1 + vacaPct2 + vacaPct3;
  let vacaValTotal = (vacaPct1 * vacaVal1 + vacaPct2 * vacaVal2 + vacaPct3 * vacaVal3) / (vacaPctTotal || 1);
  document.getElementById("vacaPctTotal").innerText = toBR2(vacaPctTotal).replace(",00", "") + "%";
  document.getElementById("vacaValTotal").innerText = toBR2(vacaValTotal);

  // Resultado Desossa - VACA (usa o resultado do calculoCenario)
  let mediaKgVaca = resultadosVaca.mediaKg;
  let vacaTR = mediaKgVaca * (vacaPct1 / 100);
  let vacaQuebra = val("vacaQuebra") / 100;
  let vacaTRDesossado = vacaTR * (1 - vacaQuebra);
  let vacaRendimento = val("vacaRendimento");
  let vacaCustoDesossa = val("vacaCustoDesossa");
  let vacaVendaTR = val("vacaVendaTR");
  let vacaSoma = (vacaVal1 / (vacaRendimento || 1)) + vacaCustoDesossa;
  let vacaResultado = vacaVendaTR - vacaSoma;
  let vacaValorCabeca = vacaResultado * vacaTRDesossado;
  document.getElementById("vacaTR").innerText = toBR2(vacaTR);
  document.getElementById("vacaTRDesossado").innerText = toBR2(vacaTRDesossado);
  document.getElementById("vacaSoma").innerText = toBR2(vacaSoma);
  document.getElementById("vacaResultado").innerText = toBR2(vacaResultado);
  aplicarValor("vacaValorCabeca", vacaValorCabeca);
}

// Eventos para recalcular em tempo real
document.querySelectorAll("input, select").forEach(el => {
  // O 'change' é mais apropriado para selects e checkboxes, 'input' para digitação
  const eventType = el.tagName.toLowerCase() === 'select' || el.type === 'checkbox' ? 'change' : 'input';
  el.addEventListener(eventType, calcular);
});

// Ocultar cenários no início
document.addEventListener("DOMContentLoaded", () => {
  document.querySelector(".cenarios-container").style.display = "none";
});
</script>

</body>
</html>