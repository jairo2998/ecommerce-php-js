<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Projeto 01 - Estrutura HTML5">
    <meta name="author" content="Jairo Mendes">
    <meta name="keywords" content="HTML5, CSS3, JavaScript, Projeto01">
    <title>Projeto 01</title>
</head>
<body>
    <header>
        <div class="center">
            <div class="logo">Logomarca</div>
            <nav class="desktop">
                <ul>
                    <li><a href="#">Home</a></li>
                    <li><a href="#">Sobre</a></li>
                    <li><a href="#">Serviços</a></li>
                    <li><a href="#">Contato</a></li>
                </ul>        
            </nav>
            <nav class="mobile">
                <ul>
                    <li><a href="#">Home</a></li>
                    <li><a href="#">Sobre</a></li>
                    <li><a href="#">Serviços</a></li>
                    <li><a href="#">Contato</a></li>
                </ul>
            </nav>
        </div><!-- Fim center -->
    </header>
    <section class="banner-principal">
        <div class="center">
            <form action="">
                <h2>Qual o seu e-mail?</h2>
                <input type="email" name="email" placeholder="Digite seu e-mail" required>
                <button type="submit">Enviar</button>
            </form>
        </div><!-- Fim center -->
    </section> <!-- Fim Banner Principal -->

    <section class="descricao-autor">
        <div class="center">
            <div class="w50">
                <h2>Jairo Medeiros Mendes</h2>
                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Dicta fuga maiores, molestias in optio vero, quis dolore iusto explicabo ut vel! Iste, atque architecto? Quaerat sed expedita eaque provident libero.</p>
                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Dicta fuga maiores, molestias in optio vero, quis dolore iusto explicabo ut vel! Iste, atque architecto? Quaerat sed expedita eaque provident libero.</p>
            </div><!-- Fim w50 -->
            <div class="w50">
                <img class="foto-autor" src="images/foto-autor.jpg" alt="Foto do Autor">
            </div><!-- Fim w50 -->
        </div><!-- Fim center -->
    </section> <!-- Fim Descrição Autor -->

    <section class="especialidades">
        <h2 class="titulo-especialidades">Especialidades</h2>
        <div class="center">
            <div class="box-especialidade">
                <h3><i class="fa fa-css3" aria-hidden="true"></i></h3>
                <h4>CSS3</h4>
                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Quisquam, quidem.</p>
            </div><!-- Fim box-especialidade -->
            <div class="box-especialidade">
                <h3><i class="fa fa-html5" aria-hidden="true"></i></h3>
                <h4>HTML5</h4>
                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Quisquam, quidem.</p>
            </div><!-- Fim box-especialidade -->
            <div class="box-especialidade">
                <h3><i class="fa fa-js" aria-hidden="true"></i></h3>
                <h4>JavaScript</h4>
                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Quisquam, quidem.</p>
            </div><!-- Fim box-especialidade -->
        </div><!-- Fim center -->
    </section><!-- Fim Especialidades -->
    <section.extras>
        <div class="center">
            <div class="w50">
                <h2 class="title">Depoimentos</h2>
                <div class="depoimento-single">
                    <p class="depoimento-descricao">"Lorem ipsum dolor sit amet consectetur adipisicing elit. Quisquam, quidem."</p>
                    <p class="nome-autor">- Jairo Mendes</p>
                </div><!-- Fim depoimento-single -->    
                <div class="depoimento-single">
                    <p class="depoimento-descricao">"Lorem ipsum dolor sit amet consectetur adipisicing elit. Quisquam, quidem."</p>
                    <p class="nome-autor">- Jairo Mendes</p>    
                </div><!-- Fim depoimento-single -->
            </div><!-- Fim w50 -->
            <div class="w50">
                <h2 class="title">Serviços</h2>
                <div class="servicos">
                    <ul>
                        <li>                            
                            Lorem ipsum dolor sit amet consectetur adipisicing elit. Quisquam, quidem.
                        </li>
                        <li>                            
                            Lorem ipsum dolor sit amet consectetur adipisicing elit. Quisquam, quidem.
                        </li>
                        <li>                            
                            Lorem ipsum dolor sit amet consectetur adipisicing elit. Quisquam, quidem.
                        </li>
                    </ul>
                </div><!-- Fim servicos -->
                
                </div><!-- Fim servicos-single -->
            </div><!-- Fim w50 -->
        </div><!-- Fim center -->
    </section><!-- Fim extras -->

    <footer>
        <div class="center">
            <p>Todos os direitos reservados © 2023</p>
        </div><!-- Fim center -->
    </footer>
</body>
</html>