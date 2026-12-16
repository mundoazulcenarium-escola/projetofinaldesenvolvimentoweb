<header class="site-header">
    <div class="container header-content">
        <a href="<?=BASE_URL ?>index.php" class=logo>Minha Vitrine</a>
        <button class="menu-toggle" type="button" aria-lable="Abrir menu" aria-controls="menu-principal" aria-expanded="false">
            <span></span>
            <span></span>
            <span></span>
        </button>

        <nav class="menu" id="menu-principal" aria-lable="Menu principal">
            <a href="<?=BASE_URL ?>index.php">Home</a>
            <a href="<?=BASE_URL ?>pages/produtos.php">Produtos</a>
            <a href="<?=BASE_URL ?>pages/contato.php">Contato</a>
            <?php if(!empty($_SESSION['usuario_id'])): ?>
                <a href="<?=BASE_URL ?>pages/minha_conta.php">Minha conta</a>
                <a href="<?=BASE_URL ?>pages/config.php">Login</a>   
            <?php else: ?>
                <a href="<?=BASE_URL ?>pages/login.php">Entrar</a>
                <a href="<?=BASE_URL ?>pages/register.php">Cadastre-se</a>
            <?php endif; ?>
        </nav>
        

    </div>
</header>