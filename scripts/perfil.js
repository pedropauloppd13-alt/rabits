    $nome_org = $('#nome-perfil').val();
    $email_org = $('#email-perfil').val();
    $altura_org = $('#altura-perfil').val();
    $peso_org = $('#peso-perfil').val();


$('#edit-perfil').click(function() {
    $("#img-input").show();

    if (!$('.edit-perfil').prop('disabled')) {
        const formData = new FormData();
        formData.append("nome", $('#nome-perfil').val());
        formData.append("email", $('#email-perfil').val());
        formData.append("altura", $('#altura-perfil').val());
        formData.append("peso", $('#peso-perfil').val());

        const imagem = document.getElementById("img-input").files[0];
        if (imagem) {
            formData.append("pfp", imagem);
        }

        $('.edit-perfil').prop('disabled', true);
        $('.edit-perfil').css('border', 'none');
        $('#edit-perfil  img').attr('src', 'images/icones/pencil-square.svg');

        $.ajax({
            url: "backend/config-perfil.php",
            method: "POST",
            dataType: "text",
            processData: false,
            contentType: false,
            data: formData
        }).done(function(response) {
            console.log("Resposta do PHP:", response);
            if (response.trim() === "sucesso") {
                console.log("sucesso");
                $('#img-input').hide();
                window.location.href = "perfil.php";
                $nome_org = $('#nome-perfil').val();
                $email_org = $('#email-perfil').val();
                $altura_org = $('#altura-perfil').val();
                $peso_org = $('#peso-perfil').val();
            }
            else{
                $('#img-input').hide();
                alert("Erro ao atualizar perfil: " + response);
                $('#nome-perfil').val($nome_org);
                $('#email-perfil').val($email_org);
                $('#altura-perfil').val($altura_org);
                $('#peso-perfil').val($peso_org);
            }
        }).fail(function(xhr) {
            $('#img-input').hide();
            alert("Falha ao atualizar perfil: " + (xhr.responseText || xhr.statusText));
        });

        return;
    }
    $('.edit-perfil').prop('disabled', false);
    $('.edit-perfil').css('border', '1px solid #ccc');
    $('#edit-perfil  img').attr('src', 'images/icones/check-lg.svg');
});

$("#exclude .btn").click(function(){
    if(confirm("Vai apagar sua conta? Você perderá todas as suas fichas!")){
        if(confirm("Sua conta será apagada para sempre, é muito tempo. \n\nContinuar?")){
            location.href = "backend/excluir-conta.php";
        }
    }
})

$("#img-input").change(function() {
    const imagem = this.files[0];
    if (!imagem) {
        return;
    }

    const tiposPermitidos = ["image/jpeg", "image/png"];
    if (!tiposPermitidos.includes(imagem.type) || imagem.size > 8 * 1024 * 1024) {
        $(this).val('');
        alert("Selecione uma imagem JPG ou PNG de até 8 MB.");
    }
});

$("#img-input").hide();