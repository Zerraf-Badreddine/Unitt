<div class="navbar">
    <nav>
        <ul class="sidebar">
            <li onclick=hideSidebar()>
                <a href="#">
                    <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px"
                        fill="#000">
                        <path
                            d="m256-200-56-56 224-224-224-224 56-56 224 224 224-224 56 56-224 224 224 224-56 56-224-224-224 224Z" />
                    </svg>
                </a>
            </li>
            <li><a href="#">Home</a></li>
            <li><a href="#">Profile</a></li>
            <li><a href="#">UniVerces</a></li>
            <li><a href="#">MyQAs</a></li>
            <li><a href="#">MyLib</a></li>
            <li><a href="#">About Us</a></li>
            <li><a href="#">Contact</a></li>
        </ul>
        <ul>
            <li><a href="#">Unitt</a></li>
            <li class="hideOnMobile"><a href="#">Home</a></li>
            <li class="hideOnMobile"><a href="#">UniVerces</a></li>
            <li class="hideOnMobile"><a href="#">MyQAs</a></li>
            <li class="hideOnMobile"><a href="#">MyLib</a></li>
            <li class="hideOnMobile"><a href="#">About Us</a></li>
            <li class="hideOnMobile"><a href="#">Contact</a></li>
            <li class="menu-button" onclick=showSidebar()>
                <a href="#">
                     <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px"
                        fill="#000">
                        <path d="M120-240v-80h720v80H120Zm0-200v-80h720v80H120Zm0-200v-80h720v80H120Z" />
                    </svg>
                </a>
            </li>
        </ul>
    </nav>
</div>

<script>
    function showSidebar() {
        document.querySelector('.sidebar').style.display = 'flex';
    }

    function hideSidebar() {
        document.querySelector('.sidebar').style.display = 'none';
    }
</script>
