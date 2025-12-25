<?php
// Esta página não precisa de login, então não há necessidade de conexões com o banco de dados ou sessões
?>
<!DOCTYPE html>
<html lang="PT-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FAQ - AlugCar</title>
    <link rel="stylesheet" href="styles.css">
    <script>
        function toggleAnswer(id) {
            var answer = document.getElementById(id);
            if (answer.style.display === "none") {
                answer.style.display = "block";
            } else {
                answer.style.display = "none";
            }
        }
    </script>
</head>
<body>
    <header>
        <nav>
            <ul>
                <li><a href="inicio.php">Início</a></li>
                <li><a href="index.php">Logar</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <h1>FAQ - Perguntas Frequentes</h1>
            <div class="faq-container">
                <!-- Pergunta 1 -->
                <div class="faq-item">
                    <h2 onclick="toggleAnswer('answer1')" class="faq-question">Quais são os requisitos para alugar um carro para trabalhar como motorista de aplicativo?</h2>
                    <p id="answer1" class="faq-answer" style="display:none;">Os requisitos podem variar, mas geralmente incluem: ser maior de 21 anos, ter CNH válida e com tempo mínimo de 1 ano, ser proprietário do carro ou fazer o aluguel de um carro habilitado para motoristas de aplicativo e ter documentação do veículo em dia.</p>
                </div>

                <!-- Pergunta 2 -->
                <div class="faq-item">
                    <h2 onclick="toggleAnswer('answer2')" class="faq-question">Qual é o valor médio do aluguel de carro para motoristas de aplicativo?</h2>
                    <p id="answer2" class="faq-answer" style="display:none;">O valor do aluguel pode variar entre R$ 60 e R$ 150 por dia, dependendo do modelo do carro e da locadora. É importante sempre verificar o que está incluso no contrato.</p>
                </div>

                <!-- Pergunta 3 -->
                <div class="faq-item">
                    <h2 onclick="toggleAnswer('answer3')" class="faq-question">Qual o lucro médio ganho por hora de um motorista que roda na categoria mais baixa dos aplicativos?</h2>
                    <p id="answer3" class="faq-answer" style="display:none;">O lucro médio por hora pode variar entre R$ 15 a R$ 42, dependendo da cidade, demanda e tempo de espera. A categoria mais baixa tende a ter ganhos menores, mas também oferece uma maior frequência de corridas.</p>
                </div>

                <!-- Pergunta 4 -->
                <div class="faq-item">
                    <h2 onclick="toggleAnswer('answer4')" class="faq-question">Eu posso alugar um carro apenas por um dia?</h2>
                    <p id="answer4" class="faq-answer" style="display:none;">Sim, algumas locadoras oferecem aluguel diário, porém com valores que podem ser mais altos. A maioria das locadoras exige aluguel por períodos maiores, como semanal ou mensal.</p>
                </div>

                <!-- Pergunta 5 -->
                <div class="faq-item">
                    <h2 onclick="toggleAnswer('answer5')" class="faq-question">O carro alugado pode ser utilizado para outros fins além de motoristas de aplicativo?</h2>
                    <p id="answer5" class="faq-answer" style="display:none;">Geralmente, o carro alugado para motoristas de aplicativo pode ser usado para outros fins, mas é importante verificar o contrato com a locadora, pois algumas podem ter restrições para uso pessoal ou viagens longas.</p>
                </div>

                <!-- Pergunta 6 -->
                <div class="faq-item">
                    <h2 onclick="toggleAnswer('answer6')" class="faq-question">Posso devolver o carro alugado antes do término do contrato?</h2>
                    <p id="answer6" class="faq-answer" style="display:none;">A devolução antecipada do carro pode ser permitida, mas pode haver multas ou taxas extras dependendo do contrato. É importante verificar os termos antes de alugar.</p>
                </div>

                <!-- Pergunta 7 -->
                <div class="faq-item">
                    <h2 onclick="toggleAnswer('answer7')" class="faq-question">Há uma quilometragem limite para o aluguel de carro para motoristas de aplicativo?</h2>
                    <p id="answer7" class="faq-answer" style="display:none;">Sim, muitas locadoras estabelecem um limite de quilometragem mensal ou diário. Exceder esse limite pode resultar em taxas extras. Verifique as condições do contrato antes de alugar.</p>
                </div>

                <!-- Pergunta 8 -->
                <div class="faq-item">
                    <h2 onclick="toggleAnswer('answer8')" class="faq-question">O que está incluso no contrato de aluguel de carro?</h2>
                    <p id="answer8" class="faq-answer" style="display:none;">O contrato geralmente inclui o aluguel do carro, seguro básico, e assistência em caso de emergência. Outros itens como manutenção, GPS ou motorista adicional podem ser cobrados à parte.</p>
                </div>

                <!-- Pergunta 9 -->
                <div class="faq-item">
                    <h2 onclick="toggleAnswer('answer9')" class="faq-question">Quais fatores devem ser levados em consideração para analisar a viabilidade do aluguel dentro da realidade do motorista?</h2>
                    <p id="answer9" class="faq-answer" style="display:none;">É essencial considerar o custo do aluguel, o consumo de combustível, as taxas de aplicativo, a demanda de corridas, a manutenção do carro e o tempo de trabalho. Uma análise cuidadosa ajudará a determinar se o aluguel é uma opção viável financeiramente.</p>
                </div>

            </div>
    </main>

    <footer>
        <p>&copy; 2024 AlugCar. Todos os direitos reservados.</p>
    </footer>

</body>
</html>
