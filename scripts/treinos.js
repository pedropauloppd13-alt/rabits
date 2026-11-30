$(document).ready(function() {

    const container = $('.atividades-container');
    const modalEl = document.getElementById('dialog-criar-atividade');
    const modal = new bootstrap.Modal(modalEl);

    let atividadeEditando = null;

    //ALTERNAR CONFIGs
    $('input[name="tipo"]').change(function() {
        $('.config-serie, .config-tempo').hide();

        if ($(this).val() === 'series') {
            $('.config-serie').show();
        } else if ($(this).val() === 'tempo') {
            $('.config-tempo').show();
        }
    });

    //LIMPAR FORM
    function limparFormulario() {
        $('#nome-atividade').val('');
        $('#descricao').val('');
        $('#quantidade-series').val('');
        $('#quantidade-repeticoes').val('');
        $('#descanso-series').val('');
        $('#tempo-atividade').val('');
        $('#peso').val('');

        $('input[name="tipo"]').prop('checked', false);

        $('.config-serie, .config-tempo').hide();

        atividadeEditando = null;

        $('#salvar').text('Salvar atividade');
    }

    // LISTAR ATIVIDADES
    function carregarAtividades() {

        $.ajax({
            url: 'backend/treinos.php',
            method: 'GET',
            data: {
                acao: 'listar',
                ficha_id: fichaId
            },
            dataType: 'json',

            success: function(response) {
                if (!response.sucesso) {
                    alert('Erro ao carregar atividades: ' + response.mensagem);
                    return;
                }

                container.find('.atividade-card').remove();
                response.atividades.forEach(function(atividade, indice) {
                    atualizarNumeracao();
                    const card = $(`
                        <div class="card atividade-card">

                            <div class="card-body">

                                <div class="d-flex align-items-center gap-2 mb-2">
                                    <span class="badge bg-secondary atividade-ordem"></span>
                                    <h5 class="card-title mb-0"></h5>
                                </div>

                                <p class="atividade-descricao">
                                    <strong>Descrição:</strong>
                                    <span class="descricao-texto"></span>
                                </p>

                                <div class="atividade-detalhes"></div>

                                <div class="atividade-acoes">

                                    <button type="button"
                                        class="btn btn-outline-secondary btn-sm mover-atividade subir-atividade"
                                        aria-label="Mover atividade para cima">
                                        ↑
                                    </button>

                                    <button type="button"
                                        class="btn btn-outline-secondary btn-sm mover-atividade descer-atividade"
                                        aria-label="Mover atividade para baixo">
                                        ↓
                                    </button>

                                    <button type="button"
                                        class="btn btn-primary btn-sm editar-atividade">
                                        Editar
                                    </button>

                                    <button type="button"
                                        class="btn btn-danger btn-sm excluir-atividade">
                                        Excluir
                                    </button>
                                </div>
                            </div>
                        </div>
                    `);

                    //IDENTIFICAÇÃO
                    card.attr('data-id', atividade.id);

                    card.find('.card-title').text(atividade.nome);
                    card.find('.atividade-ordem').text(indice + 1);

                    //DESCRIÇÃO
                    card.find('.descricao-texto').text(
                        atividade.descricao && atividade.descricao.trim() ?
                        atividade.descricao.trim() :
                        'Não informada'
                    );
                    const detalhes = card.find('.atividade-detalhes');

                    //TEMPO
                    if (
                        atividade.tempo != null &&
                        atividade.tempo !== ''
                    ) {
                        detalhes.append(
                            $('<p>')
                            .addClass('atividade-meta')
                            .text(`Tempo: ${atividade.tempo} segundos`)
                        );
                    }
                    //SÉRIES E REPETIÇÕES
                    if (
                        atividade.series != null &&
                        atividade.series !== '' &&
                        atividade.repeticoes != null &&
                        atividade.repeticoes !== ''
                    ) {
                        detalhes.append(
                            $('<p>')
                            .addClass('atividade-meta')
                            .text(
                                `Séries: ${atividade.repeticoes} repetições / ${atividade.series} séries`
                            )
                        );
                    }
                    //PESO
                    if (
                        atividade.peso != null &&
                        atividade.peso !== ''
                    ) {
                        detalhes.append(
                            $('<p>')
                            .addClass('atividade-meta')
                            .text(`Peso: ${atividade.peso} kg`)
                        );
                    }
                    //ARMAZENAR DADOS
                    card.data('atividade', atividade);

                    //ADD CARD
                    $('#criar-atividade-card').before(card);

                });
            },

            error: function() {
                alert('Erro ao carregar atividades.');
            }
        });
    }

    //ABRIR MODAL
    $('#criar-atividade-card').click(function(e) {
        e.preventDefault();
        limparFormulario();
        modal.show();
    });

    //EDITAR ATIVIDADE
    container.on('click', '.editar-atividade', function() {

        const card = $(this).closest('.atividade-card');
        const atividade = card.data('atividade');

        limparFormulario();

        atividadeEditando = atividade.id;

        $('#nome-atividade').val(atividade.nome);
        $('#descricao').val(atividade.descricao || '');

        //PESO
        $('#peso').val(
            atividade.peso != null ? atividade.peso : ''
        );

        //CONFIGs POR TEMPO
        if (
            atividade.tempo != null &&
            atividade.tempo !== ''
        ) {
            $('#tempo')
                .prop('checked', true)
                .trigger('change');
            $('#tempo-atividade').val(atividade.tempo);
        } else {

            // CONFIGURAÇÃO POR SÉRIES
            $('#series')
                .prop('checked', true)
                .trigger('change');
            $('#quantidade-series').val(
                atividade.series != null ? atividade.series : ''
            );
            $('#quantidade-repeticoes').val(
                atividade.repeticoes != null ? atividade.repeticoes : ''
            );
            $('#descanso-series').val(
                atividade.tempoDescansoSegundos != null ?
                atividade.tempoDescansoSegundos :
                ''
            );
        }
        $('#salvar').text('Atualizar atividade');

        modal.show();
    });

    // EXCLUIR ATIVIDADE
    container.on('click', '.excluir-atividade', function() {

        const card = $(this).closest('.atividade-card');
        const atividade = card.data('atividade');

        if (!confirm(`Deseja excluir a atividade "${atividade.nome}"?`)) {
            return;
        }

        $.ajax({
            url: 'backend/treinos.php',
            method: 'POST',
            data: {
                acao: 'excluir',
                id: atividade.id,
                ficha_id: fichaId
            },
            dataType: 'json',

            success: function(response) {
                if (!response.sucesso) {
                    alert('Erro ao excluir atividade: ' + response.mensagem);
                    return;
                }
                carregarAtividades();
            },
            error: function() {
                alert('Erro ao excluir atividade.');
            }
        });
    });

    //SALVAR/ATUALIZAR ATIVIDADE
    $('#salvar').click(function() {

        const tipo = $('input[name="tipo"]:checked').val();

        const dados = {
            acao: atividadeEditando ? 'editar' : 'criar',

            id: atividadeEditando,
            ficha_id: fichaId,
            tipo: tipo,
            nome: $('#nome-atividade').val().trim(),
            descricao: $('#descricao').val().trim(),
            series: tipo === 'series' ?
                $('#quantidade-series').val() : null,
            repeticoes: tipo === 'series' ?
                $('#quantidade-repeticoes').val() : null,
            tempoDescansoSegundos: tipo === 'series' ?
                $('#descanso-series').val() : null,
            tempo: tipo === 'tempo' ?
                $('#tempo-atividade').val() : null,
            peso: $('#peso').val() || null
        };

        //VALIDAR NOME
        if (!dados.nome) {
            alert('Informe o nome da atividade.');
            return;
        }

        //VALIDAR TIPO
        if (!tipo) {
            alert('Selecione Séries ou Tempo.');
            return;
        }

        $.ajax({
            url: 'backend/treinos.php',
            method: 'POST',
            data: dados,
            dataType: 'json',

            success: function(response) {
                if (!response.sucesso) {
                    alert('Erro: ' + response.mensagem);
                    return;
                }

                modal.hide();
                limparFormulario();
                carregarAtividades();
            },

            error: function(xhr) {
                const resposta = xhr.responseJSON;
                alert(
                    resposta && resposta.mensagem ?
                    resposta.mensagem :
                    'Erro ao salvar atividade.'
                );
            }
        });
    });

    carregarAtividades();

    //ATUALIZAR NUMERAÇÃO E ESTADO DOS BOTÕES
    function atualizarNumeracao() {

        const cards = container.find('.atividade-card');
        const total = cards.length;

        cards.each(function(indice) {
            const card = $(this);

            card.find('.atividade-ordem').text(indice + 1);

            //PRIMEIRA ATIVIDADE NÃO SOBE
            card.find('.subir-atividade').prop(
                'disabled',
                indice === 0
            );

            //ÚLTIMA ATIVIDADE NÃO DESCE
            card.find('.descer-atividade').prop(
                'disabled',
                indice === total - 1
            );
        });
    }

    //SALVAR ORDEM NO BANCO
    function salvarOrdem() {

        const ids = container.find('.atividade-card').map(function() {
            return $(this).attr('data-id');
        }).get();
        if (ids.length === 0) {
            return;
        }

        //EVITAR NOVOS CLIQUES DURANTE O SALVAMENTO
        container.find('.mover-atividade').prop('disabled', true);

        $.ajax({
            url: 'backend/treinos.php',
            method: 'POST',
            data: {
                acao: 'reordenar',
                ficha_id: fichaId,
                ordens: ids
            },

            dataType: 'json',
            success: function(response) {
                if (!response.sucesso) {

                    alert(
                        response.mensagem ||
                        'Erro ao atualizar a ordem.'
                    );
                    carregarAtividades();
                    return;
                }

                atualizarNumeracao();
            },
            error: function(xhr) {
                const resposta = xhr.responseJSON;
                alert(
                    resposta && resposta.mensagem ?
                    resposta.mensagem :
                    'Erro ao salvar a ordem das atividades.'
                );
                carregarAtividades();
            }
        });
    }

    //MOVER ATIVIDADE PARA CIMA
    container.on('click', '.subir-atividade', function() {

        const card = $(this).closest('.atividade-card');
        const anterior = card.prevAll('.atividade-card').first();
        if (!anterior.length) {
            return;
        }

        //TROCAR POSIÇÃO NO HTML
        card.insertBefore(anterior);
        atualizarNumeracao();

        //SALVAR NOVA
        salvarOrdem();
    });


    //MOVER ATIVIDADE PARA BAIXO
    container.on('click', '.descer-atividade', function() {

        const card = $(this).closest('.atividade-card');
        const proxima = card.nextAll('.atividade-card').first();
        if (!proxima.length) {
            return;
        }

        //TROCAR POSIÇÃO NO HTML
        card.insertAfter(proxima);
        atualizarNumeracao();

        //SALVAR NOVA
        salvarOrdem();
    });
});