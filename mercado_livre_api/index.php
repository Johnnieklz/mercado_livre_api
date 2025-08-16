<!DOCTYPE html>
<html lang="pt">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <link rel="stylesheet" href="style.css" />
    <title>Projeto Integrador</title>
  </head>

  <body>
    <!-- Olá, Mundo! -->

    <header>
      <img
        src="https://http2.mlstatic.com/frontend-assets/ml-web-navigation/ui-navigation/6.6.128/mercadolibre/pt_logo_large_plus.webp"
        alt="Logo do MercadoLivre"
      />

      <svg
        id="svg-icone"
        width="22"
        xmlns="http://www.w3.org/2000/svg"
        fill="none"
        viewBox="0 0 24 24"
        stroke-width="1.5"
        stroke="currentColor"
        class="svg-icone"
      >
        <path
          stroke-linecap="round"
          stroke-linejoin="round"
          d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z"
        />
      </svg>
    </header>

    <section class="secao-produto">
      <div class="container">
        <h1>Todos os produtos</h1>

        <div class="produtos">
        <?php

                #Conectando
                $conexao = mysqli_connect("localhost", "root", "", "db_mercado_livre")
                or die(mysqli_connect_error());

                #Select
                $sql_consulta = "SELECT * FROM produtos";
                $linhas_pro = mysqli_query($conexao, $sql_consulta)
                or die(mysqli_error($conexao));
        ?>





        <?php
              while($linhas = mysqli_fetch_array($linhas_pro)){

                echo "<div class='produto'>";
                

                $imagem = $linhas['pro_img'];

                echo "<img src='$imagem' class='produto__img'/>";
              
                echo "<p>";
                echo $linhas['titulo'];
                echo $linhas['descricao'];
                echo "</p>";

                echo $linhas['valor']."<br>";
                echo $linhas['pro_metodo']."<br>";

                echo "</div>";
              }
        ?>
    <!-- Metodologia BEM -->
    
        </div>
      </div>
    </section>

    <footer>
      <div class="container container--footer">
        <div class="diferenciais">
          <div class="diferencial">
            <img
              src="https://http2.mlstatic.com/storage/homes-korriban/assets/images/ecosystem/payment.svg"
              alt="Ícone do Diferencial"
            />

            <h2 class="diferencial__h2">Escolha como pagar</h2>

            <p>
              Com Mercado Pago, você paga com cartão, boleto ou Pix. Você também
              pode pagar em até 12x sem cartão com a Linha de Crédito.
            </p>
          </div>

          <div class="barra-vertical"></div>

          <div class="diferencial">
            <img
              src="https://http2.mlstatic.com/storage/homes-korriban/assets/images/ecosystem/shipping.svg"
              alt="Ícone do Diferencial"
            />

            <h2 class="diferencial__h2">Frete grátis a partir de R$ 19</h2>

            <p>
              Ao se cadastrar no Mercado Livre, você tem frete grátis em
              milhares de produtos.
            </p>
          </div>

          <div class="barra-vertical"></div>

          <div class="diferencial">
            <img
              src="https://http2.mlstatic.com/storage/homes-korriban/assets/images/ecosystem/protected.svg"
              alt="Ícone do Diferencial"
            />

            <h2 class="diferencial__h2">Segurança, do início ao fim</h2>

            <p>
              Você não gostou do que comprou? Devolva! No Mercado Livre não há
              nada que você não possa fazer, porque você está sempre protegido.
            </p>
          </div>
        </div>

        <div class="copyright">
          <p>Copyright © 1999-2025  LTDA.</p>
          <p>
            CNPJ n.º 03.001.111/0001-41 / Av. das Nações Unidas, nº 1.003,
            Bonfim, Osasco/SP - CEP 12345-903 - empresa do grupo Mercado Livre.
          </p>
        </div>
      </div>
    </footer>
  </body>
</html>
