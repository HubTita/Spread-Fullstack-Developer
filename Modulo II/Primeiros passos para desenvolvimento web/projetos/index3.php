<html lang="pt-BR">
<head>
    <meta charset="utf-8"> <!-- Definição de caracteres -->

    <meta name="viewport" content="width=device-width, initial-scale=1"> <!-- Config para Mobile -->

    <title>Desafio Ultima Aula!</title>

    <!-- ===================== CSS ===================== -->
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.14.2/themes/base/jquery-ui.css"> <!-- CSS do jQuery UI -->
    <link rel="stylesheet" href="/resources/demos/style.css"> <!-- CSS local da página -->
	
	<style>
		#button {
			margin-bottom: 50px;
		}

		#effect {
			margin-top: 10px;
		}
	</style>

    <!-- ===================== JavaScript ===================== -->
    <script src="https://code.jquery.com/jquery-3.7.1.js"></script> <!-- Biblioteca jQuery -->
    <script src="https://code.jquery.com/ui/1.14.2/jquery-ui.js"></script> <!-- Biblioteca jQuery UI -->

    <!-- Script inline para inicializações -->
    <script>
        $(function() {
            // Inicializa acordeão
            $("#accordion").accordion();

            // Animação do botão e efeito
            var state = true;
            $("#button").on("click", function() {
                if (state) {
                    $("#effect").animate({
                        backgroundColor: "#aa0000",
                        color: "#fff",
                        width: 500
                    }, 1000);
                } else {
                    $("#effect").animate({
                        backgroundColor: "#fff",
                        color: "#000",
                        width: 240
                    }, 1000);
                }
                state = !state;
            });
        });
    </script>
</head>

<body>
	<div class="toggler">
		<div id="effect" class="ui-widget-content ui-corner-all">
			<h3 class="ui-widget-header ui-corner-all">Animate</h3>
			<p>
				Etiam libero neque, luctus a, eleifend nec, semper at, lorem. Sed pede. Nulla lorem metus, adipiscing ut, luctus sed, hendrerit vitae, mi.
			</p>
		</div>
	</div>
 
	<button id="button" class="ui-state-default ui-corner-all">Toggle Effect</button>

    <div id="accordion">
        <h3>Section 1</h3>
        <div>
            <p>
                Mauris mauris ante, blandit et, ultrices a, suscipit eget, quam. Integer
                ut neque. Vivamus nisi metus, molestie vel, gravida in, condimentum sit
                amet, nunc. Nam a nibh. Donec suscipit eros. Nam mi. Proin viverra leo ut
                odio. Curabitur malesuada. Vestibulum a velit eu ante scelerisque vulputate.
            </p>
        </div>

        <h3>Section 2</h3>
        <div>
            <p>
                Sed non urna. Donec et ante. Phasellus eu ligula. Vestibulum sit amet
                purus. Vivamus hendrerit, dolor at aliquet laoreet, mauris turpis porttitor
                velit, faucibus interdum tellus libero ac justo. Vivamus non quam. In
                suscipit faucibus urna.
            </p>
        </div>

        <h3>Section 3</h3>
        <div>
            <p>
                Nam enim risus, molestie et, porta ac, aliquam ac, risus. Quisque lobortis.
                Phasellus pellentesque purus in massa. Aenean in pede. Phasellus ac libero
                ac tellus pellentesque semper. Sed ac felis. Sed commodo, magna quis
                lacinia ornare, quam ante aliquam nisi, eu iaculis leo purus venenatis dui.
            </p>
            <ul>
                <li>List item one</li>
                <li>List item two</li>
                <li>List item three</li>
            </ul>
        </div>

        <h3>Section 4</h3>
        <div>
            <p>
                Cras dictum. Pellentesque habitant morbi tristique senectus et netus
                et malesuada fames ac turpis egestas. Vestibulum ante ipsum primis in
                faucibus orci luctus et ultrices posuere cubilia Curae; Aenean lacinia
                mauris vel est.
            </p>
            <p>
                Suspendisse eu nisl. Nullam ut libero. Integer dignissim consequat lectus.
                Class aptent taciti sociosqu ad litora torquent per conubia nostra, per
                inceptos himenaeos.
            </p>
        </div>
    </div>
</body>
</html>