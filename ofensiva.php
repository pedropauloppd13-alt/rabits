<?php
include 'backend/login-check.php';
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rabits</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="styles/minhas-cores-claro.css">
    <link rel="stylesheet" href="styles/style.css">
    <link rel="stylesheet" href="styles/ofensiva.css">
    <script src="scripts/jquery-4.0.0.min.js"></script>
</head>

<body class="d-flex flex-column">
   <!--Navbar-->
    <?php include 'nav.php'?>
     <!--Main-->
    <main>

        <!--Ofensiva-->
        <div class="container">
            <div class="ofensiva-header">
                <h1><img src="images/icones/fire2.svg" alt="fire" id="fire">Ofensiva</h1>
                <h3>Sua ofensiva atual é <span id="ofensiva-atual"><?php echo $_SESSION['ofensiva_atual'] ?? 0; ?></span></h3>
                <h3>Seu recorde é <span id="ofensiva-recorde"><?php echo $_SESSION['ofensiva_recorde'] ?? 0; ?></span></h3>
            </div>
            <div class="calendar-layout">
                <!-- Calendar -->
                <div class="calendar">

                    <div class="header">
                        <select class="date-selector" id="month-selector" type="button" value="September">
                            <option value="0">Janeiro</option>
                            <option value="1">Fevereiro</option>
                            <option value="2">Março</option>
                            <option value="3">Abril</option>
                            <option value="4">Maio</option>
                            <option value="5">Junho</option>
                            <option value="6">Julho</option>
                            <option value="7">Agosto</option>
                            <option value="8">Setembro</option>
                            <option value="9">Outubro</option>
                            <option value="10">Novembro</option>
                            <option value="11">Dezembro</option>
                            </select>
                        <select class="date-selector" id="interval-selector" type="button">
                            <option value="1">1</option>
                            <option value="2">2</option>
                            <option value="3">3</option>
                            <option value="4">4</option>
                            <option value="5">5</option>
                            <option value="6">6</option>
                            <option value="7">7</option>
                        </select>
                    </div>
                    <!-- Importar biblioteca do calendário -->
                    <div class="date-nav-and-indicators">
                        <div class="indicator-container">
                            <div class="indicator-line"></div>
                            <div class="indicator-dot">
                                <p>D</p>
                            </div>
                            <div class="indicator-dot">
                                <p>S</p>
                            </div>
                            <div class="indicator-dot">
                                <p>T</p>
                            </div>
                            <div class="indicator-dot">
                                <p>Q</p>
                            </div>
                            <div class="indicator-dot">
                                <p>Q</p>
                            </div>
                            <div class="indicator-dot">
                                <p>S</p>
                            </div>
                            <div class="indicator-dot">
                                <p>S</p>
                            </div>
                        </div>
                        <div class="date-nav-container">
                            
                        </div>

                    </div>

                </div>

                <!-- Ficha Calendar -->
                <div class="fichas-container">
                    <div class="meeting-card" style="display: none;">
                        <div class="header">
                            <div class="title ficha-nome">Ficha Nome</div>
                        </div>
                        <!-- Últimos seis dias -->
                        <div class="date-nav-and-indicators ficha-dias">
                            <div class="date-nav-container"></div>
                            <!-- Dia atual da semana -->
                            <div class="indicator-container">
                                <div class="indicator-line"></div>
                                <div class="indicator-dot"></div>
                                <div class="indicator-dot"></div>
                                <div class="indicator-dot"></div>
                                <div class="indicator-dot"></div>
                                <div class="indicator-dot"></div>
                                <div class="indicator-dot"></div>
                                <div class="indicator-dot indicator-active"></div>
                            </div>
                        </div>
                    </div>
                    <!--Adicionar novas fichas de ofensiva aqui-->
                </div>

            </div>
        </div>
    </main>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <script src="scripts/ofensiva.js"></script>
</body>

</html>