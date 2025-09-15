<style> 

*{
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    list-style: none;
    text-decoration: none;
}

.main-nav{
    width: 100%;
}

.main-nav ul{
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 30px 20px;
    background-color: var(--font-color);
    border-top-left-radius: 30px;
    border-top-right-radius: 30px;
}

.main-nav ul li{
    padding: 10px;
    margin: 0 10px;
    color: var(--sec-color);
}

li a{
    color: var(--sec-color);
}
li a:hover{
    color: var(--button-color);
}

</style>

<nav class="main-nav">
        <ul>
            <li><a href="./index.php">Home</a></li>
            <li><a href="./products.php">Products</a></li>
            <li><a href="./about.php">About Us</a></li>
            <li><a href="./contact.php">Contact Us</a></li>
        </ul>
</nav>