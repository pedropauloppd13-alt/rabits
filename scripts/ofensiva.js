function desenharOfensiva() {
    const container = $(".date-nav-container");
    const data = new Date();
    const ano = data.getFullYear();
    const mes_num = Number($("#month-selector").val());
    const dias_qtd = new Date(ano, mes_num + 1, 0).getDate();
    const primeiro_dia = new Date(ano, mes_num, 1).getDay();

    container.empty();
    if(mes_num < 0 || mes_num > 11) {
        console.error("Mês inválido selecionado:", mes_num);
        return;
    }
    $.ajax({
        url: "backend/dias-ofensiva.php",
        method: "GET",
        dataType: "json",
        data: {retornar: "dias"}
    }).done(function(response) {
        if (!response.success) {
            console.error(
                "Erro ao obter os dias da ofensiva:",
                response.message || "Resposta sem mensagem de erro."
            );
            return;
        }

        const dias_ofensiva = new Set(
            response.data.map(function(registro) {
                return registro.dia_treino.slice(0, 10);
            })
        );

        container.empty();

        for (let i = 0; i < primeiro_dia; i++) {
            container.append("<div class=\"day-item empty\"></div>");
        }

        for (let i = 1; i <= dias_qtd; i++) {
            const dataDia = [
                ano,
                String(mes_num + 1).padStart(2, "0"),
                String(i).padStart(2, "0")
            ].join("-");
            const classe = dias_ofensiva.has(dataDia) ? " completed" : "";

            container.append(
                "<div class=\"day-item" + classe + "\" id=\"day-" + i + "\">" +
                "<div class=\"day-number\">" + i + "</div></div>"
            );
        }
    }).fail(function(xhr) {
        const response = xhr.responseJSON;
        const mensagem = response && response.message
            ? response.message
            : "Falha na requisição (" + xhr.status + ").";

        console.error("Erro ao obter os dias da ofensiva:", mensagem);
    });
}

$("#month-selector").val(
    new Date().getMonth());
$("#month-selector").on("change", desenharOfensiva);
    $.ajax({
    url: "backend/dias-ofensiva.php",
    method: "GET",
    dataType: "json",
    data: {retornar: "get-intervalo"}
}).done(function(response){
    if(!response.success){
        console.error("Erro ao atualizar intervalo:", response.message || "Resposta sem mensagem de erro.");
    }
    else{
        $("#interval-selector").val(response.val);
    }
})

$(document).ready(function() {
    desenharOfensiva();
});

$("#interval-selector").on("change", function(){
    $.ajax({
        url: "backend/dias-ofensiva.php",
        method: "GET",
        dataType: "json",
        data: {retornar: "intervalo", num: $("#interval-selector").val()}
    }).done(function(response){
        if(!response.success){
            console.error("Erro ao atualizar intervalo:", response.message || "Resposta sem mensagem de erro.");
        }
    })
})