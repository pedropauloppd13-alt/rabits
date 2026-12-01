$(document).ready(function() {

    let atividades = [];
    let totalEtapas = 0;
    let etapasConcluidas = 0;
    let cronometro = null;
    let cronometroAtividade = null;
    let botaoAtividadeEmAndamento = null;

    //VERIFICAR HTML

    const elementos = [
        '#lista-exercicios',
        '#nome-ficha',
        '#nome-treino',
        '#contador-atividade',
        '#atividade-progresso',
        '#series-concluidas',
        '#porcentagem',
        '#barra-progresso',
        '#descanso-overlay',
        '#cronometro-descanso',
        '#pular-descanso',
        '#fechar-treino',
        '#finalizar-treino'
    ];

    //CARREGAR TREINO
    function carregarTreino() {
        $.ajax({
            url: 'backend/executar-treino.php',
            method: 'GET',
            data: {
                ficha_id: fichaId
            },
            dataType: 'json',

            success: function(response) {
                if (!response.sucesso) {
                    alert(response.mensagem || 'Não foi possível carregar o treino.');
                    return;
                }

                if (!Array.isArray(response.atividades)) {
                    alert('Formato de resposta inválido do servidor.');
                    return;
                }

                atividades = response.atividades;
                $('#nome-ficha').text(response.ficha.nome);
                $('#nome-treino').text('TREINO');

                if (atividades.length === 0) {
                    $('#lista-exercicios').text(
                        'Esta ficha não possui atividades.'
                    );

                    atualizarProgresso();
                    return;
                }

                renderizarAtividades();
                atualizarProgresso();
            },

            error: function(xhr, status, error) {
                let mensagem = 'Erro ao carregar treino.';

                if (xhr.responseJSON && xhr.responseJSON.mensagem) {
                    mensagem = xhr.responseJSON.mensagem;
                }

                alert(mensagem);
            }
        });
    }

    //RENDERIZAR ATIVIDADES
    function renderizarAtividades() {
        const lista = $('#lista-exercicios');

        lista.empty();

        totalEtapas = 0;
        etapasConcluidas = 0;

        atividades.forEach(function(atividade, indice) {
            atividade.concluida = false;

            const porTempo =
                atividade.tempo !== null &&
                atividade.tempo !== undefined &&
                atividade.tempo !== '';

            const quantidade = porTempo ?
                1 :
                Number(atividade.series || 0);

            totalEtapas += quantidade;

            const card = $(`
                <div class="exercicio">
                    <h2 class="exercicio-nome"></h2>
                    <p class="exercicio-info"></p>
                    <div class="series"></div>
                </div>
            `);

            card.find('.exercicio-nome').text(atividade.nome);

            let detalhes = '';

            if (porTempo) {
                detalhes = `Duração: ${atividade.tempo} segundos`;
            } else {
                detalhes = `${atividade.series} séries × ${atividade.repeticoes} repetições`;
            }

            if (atividade.peso !== null && atividade.peso !== '') {
                detalhes += ` | ${atividade.peso} kg`;
            }

            card.find('.exercicio-info').text(detalhes);
            const series = card.find('.series');

            if (porTempo) {
                const duracao = Number(atividade.tempo);
                series.append(`
                    <button type="button"
                        class="serie serie-tempo"
                        data-indice="${indice}"
                        data-tempo="${duracao}">
                        Iniciar ${formatarTempo(duracao)}
                    </button>
                `);
            } else {
                for (let i = 1; i <= quantidade; i++) {
                    series.append(`
                        <button type="button"
                            class="serie"
                            data-indice="${indice}"
                            data-serie="${i}">
                            ${i}
                        </button>
                    `);
                }
            }
            lista.append(card);
        });

        $('#contador-atividade').text(`1/${atividades.length}`);
        $('#atividade-progresso').text(`0/${totalEtapas}`);
    }

    //ATUALIZAR PROGRESSO
    function atualizarProgresso() {

        const porcentagem = totalEtapas > 0 ?
            Math.round((etapasConcluidas / totalEtapas) * 100) :
            0;

        $('#series-concluidas').text(
            `${etapasConcluidas} de ${totalEtapas} etapas`
        );

        $('#porcentagem').text(`${porcentagem}%`);

        $('#barra-progresso').css('width', `${porcentagem}%`);

        $('#atividade-progresso').text(
            `${etapasConcluidas}/${totalEtapas}`
        );

        const indiceAtual = atividades.findIndex(function(atividade) {
            return !atividade.concluida;
        });

        $('#contador-atividade').text(
            `${indiceAtual === -1
                ? atividades.length
                : indiceAtual + 1}/${atividades.length}`
        );
    }

    //CONCLUIR SÉRIE OU ATIVIDADE
    $('#lista-exercicios').on('click', '.serie', function() {

        const botao = $(this);
        if (botao.prop('disabled')) return;

        if (
            cronometroAtividade !== null &&
            !botao.is(botaoAtividadeEmAndamento)
        ) {
            return;
        }

        //ATIV POR TEMPO?
        if (botao.hasClass('serie-tempo')) {

            const indice = Number(botao.data('indice'));
            const duracao = Number(botao.data('tempo'));

            iniciarCronometroAtividade(botao, indice, duracao);

            return;
        }

        botao.prop('disabled', true);
        botao.addClass('concluida');

        const serie = Number(botao.data('serie'));

        if (serie) {
            botao.text('✓');
        } else {
            botao.text('Concluído ✓');
        }

        etapasConcluidas++;

        const indice = Number(botao.data('indice'));
        const atividade = atividades[indice];

        const botoes = $(
            `#lista-exercicios .serie[data-indice="${indice}"]`
        );

        const todasConcluidas =
            botoes.filter(':disabled').length === botoes.length;

        if (todasConcluidas) {
            atividade.concluida = true;
        }

        atualizarProgresso();

        const totalSeries = Number(atividade.series);
        const descanso = Number(atividade.tempoDescansoSegundos);

        if (serie && serie < totalSeries && descanso > 0) {
            iniciarDescanso(descanso);
        }
    });


    //ATUALIZAR BORDA DO CRONÔMETRO
    function atualizarProgressoDescanso(restante, total) {

        const decorrido = total - restante;

        const porcentagem = total > 0 ?
            Math.min(100, Math.max(0, (decorrido / total) * 100)) :
            100;

        $('.cronometro-circulo').css(
            '--progresso-descanso',
            `${porcentagem}%`
        );
    }


    //CRONÔMETRO DE DESCANSO
    function iniciarDescanso(segundos) {

        let restante = Number(segundos);
        const duracaoTotal = restante;

        clearInterval(cronometro);

        $('#descanso-overlay').prop('hidden', false);

        atualizarProgressoDescanso(restante, duracaoTotal);

        $('#cronometro-descanso').text(
            String(restante).padStart(2, '0')
        );

        cronometro = setInterval(function() {

            restante = Math.max(0, restante - 1);
            $('#cronometro-descanso').text(
                String(restante).padStart(2, '0')
            );
            atualizarProgressoDescanso(restante, duracaoTotal);

            if (restante <= 0) {
                encerrarDescanso();
            }
        }, 1000);
    }

    //ENCERRAR DESCANSO
    function encerrarDescanso() {

        clearInterval(cronometro);
        cronometro = null;

        $('#descanso-overlay').prop('hidden', true);
        atualizarProgressoDescanso(0, 0);
    }


    //PULAR DESCANSO
    $('#pular-descanso').click(function() {
        encerrarDescanso();
    });

    //FORMATAR TEMPO
    function formatarTempo(segundos) {
        const minutos = Math.floor(segundos / 60);
        const segundosRestantes = segundos % 60;

        return `${String(minutos).padStart(2, '0')}:${String(segundosRestantes).padStart(2, '0')}`;
    }

    //CRONÔMETRO DE ATIVIDADE TEMPO
    function iniciarCronometroAtividade(botao, indice, duracao) {
        let restante = duracao;
        botaoAtividadeEmAndamento = botao;

        botao.prop('disabled', true);
        botao.text(`Tempo: ${formatarTempo(restante)}`);

        cronometroAtividade = setInterval(function() {
            restante--;

            if (restante > 0) {
                botao.text(`Tempo: ${formatarTempo(restante)}`);
                return;
            }

            clearInterval(cronometroAtividade);
            cronometroAtividade = null;
            botaoAtividadeEmAndamento = null;

            botao
                .addClass('concluida')
                .text('Concluído ✓');

            atividades[indice].concluida = true;
            etapasConcluidas++;
            atualizarProgresso();

            //DESCANSO
            const descanso = Number(atividades[indice].tempoDescansoSegundos);

            if (descanso > 0) {
                iniciarDescanso(descanso);
            }

        }, 1000);
    }

    //FECHAR TREINO
    $('#fechar-treino').click(function() {

        if (confirm('Deseja sair do treino?')) {
            encerrarDescanso();
            window.history.back();
        }
    });

    //FINALIZAR TREINO
    $('#finalizar-treino').click(function() {

        if (confirm('Deseja finalizar o treino?')) {
            encerrarDescanso();
            alert(
                `Treino finalizado!\n${etapasConcluidas} de ${totalEtapas} etapas concluídas.`
            );
            window.location.href = 'fichas.php';
        }
    });

    //INICIAR
    if (typeof fichaId === 'undefined') {
        console.error('ERRO: fichaId não foi definido pelo PHP!');
        alert('Erro: ID da ficha não foi recebido.');
        return;
    }

    carregarTreino();

});