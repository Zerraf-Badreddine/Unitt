<!-- sidebar.php -->
<nav id="sidebar">
  <ul>
    <li>
      <span class="logo">UNIHub</span>
      <button onclick="toggleSidebar()" id="toggle-btn">
        <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#e8eaed">
          <path
            d="m313-480 155 156q11 11 11.5 27.5T468-268q-11 11-28 11t-28-11L228-452q-6-6-8.5-13t-2.5-15q0-8 2.5-15t8.5-13l184-184q11-11 27.5-11.5T468-692q11 11 11 28t-11 28L313-480Zm264 0 155 156q11 11 11.5 27.5T732-268q-11 11-28 11t-28-11L492-452q-6-6-8.5-13t-2.5-15q0-8 2.5-15t8.5-13l184-184q11-11 27.5-11.5T732-692q11 11 11 28t-11 28L577-480Z" />
        </svg>
      </button>
    </li>
    <li>
      <a href="../">
        <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#e8eaed">
          <path
            d="M240-200h120v-200q0-17 11.5-28.5T400-440h160q17 0 28.5 11.5T600-400v200h120v-360L480-740 240-560v360Zm-80 0v-360q0-19 8.5-36t23.5-28l240-180q21-16 48-16t48 16l240 180q15 11 23.5 28t8.5 36v360q0 33-23.5 56.5T720-120H560q-17 0-28.5-11.5T520-160v-200h-80v200q0 17-11.5 28.5T400-120H240q-33 0-56.5-23.5T160-200Zm320-270Z" />
        </svg>
        <span>Home</span>
      </a>
    </li>
    <!-- <li>
      <button id="show-universities-button" class="dropdown-btn">
        <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#e8eaed">
          <path
            d="M520-640v-160q0-17 11.5-28.5T560-840h240q17 0 28.5 11.5T840-800v160q0 17-11.5 28.5T800-600H560q-17 0-28.5-11.5T520-640ZM120-480v-320q0-17 11.5-28.5T160-840h240q17 0 28.5 11.5T440-800v320q0 17-11.5 28.5T400-440H160q-17 0-28.5-11.5T120-480Zm400 320v-320q0-17 11.5-28.5T560-520h240q17 0 28.5 11.5T840-480v320q0 17-11.5 28.5T800-120H560q-17 0-28.5-11.5T520-160Zm-400 0v-160q0-17 11.5-28.5T160-360h240q17 0 28.5 11.5T440-320v160q0 17-11.5 28.5T400-120H160q-17 0-28.5-11.5T120-160Zm80-360h160v-240H200v240Zm400 320h160v-240H600v240Zm0-480h160v-80H600v80ZM200-200h160v-80H200v80Zm160-320Zm240-160Zm0 240ZM360-280Z" />
        </svg>
        <span>Universities</span>
      </button>
    </li> -->
    <li>
      <button class="dropdown-btn">
        <img src="../assets/img/ensia-new-logo-1-e1677764094479.png" width="24px" height="24px" draggable="false" />
        <span>ENSIA</span>
      </button>
    </li>
    <li>
      <button onclick="toggleSubMenu(this)" class="dropdown-btn">
        <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#e8eaed">
          <path
            d="M160-160q-33 0-56.5-23.5T80-240v-480q0-33 23.5-56.5T160-800h207q16 0 30.5 6t25.5 17l57 57h320q33 0 56.5 23.5T880-640v400q0 33-23.5 56.5T800-160H160Zm0-80h640v-400H447l-80-80H160v480Zm0 0v-480 480Zm400-160v40q0 17 11.5 28.5T600-320q17 0 28.5-11.5T640-360v-40h40q17 0 28.5-11.5T720-440q0-17-11.5-28.5T680-480h-40v-40q0-17-11.5-28.5T600-560q-17 0-28.5 11.5T560-520v40h-40q-17 0-28.5 11.5T480-440q0 17 11.5 28.5T520-400h40Z" />
        </svg>
        <span>Year</span>
        <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#e8eaed">
          <path
            d="M480-361q-8 0-15-2.5t-13-8.5L268-556q-11-11-11-28t11-28q11-11 28-11t28 11l156 156 156-156q11-11 28-11t28 11q11 11 11 28t-11 28L508-372q-6 6-13 8.5t-15 2.5Z" />
        </svg>
      </button>
      <ul class="sub-menu">
        <div>
          <li><a class="year-button" id="first-year-button" onclick="toggle_first_year()" >1CP</a></li>
          <li><a class="year-button" id="second-year-button" onclick="toggle_second_year()" >2CP</a></li>
          <li><a class="year-button" id="third-year-button" onclick="toggle_third_year()" >3CP</a></li>
          <li><a class="year-button" id="forth-year-button" onclick="toggle_forth_year()" >4CP</a></li>
          <li><a class="year-button" id="fifth-year-button" onclick="toggle_fifth_year()" >5CP</a></li>
        </div>
      </ul>
    </li>
    <li>
      <button onclick="toggleSubMenu(this)" class="dropdown-btn">
        <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#e8eaed">
          <path
            d="m221-313 142-142q12-12 28-11.5t28 12.5q11 12 11 28t-11 28L250-228q-12 12-28 12t-28-12l-86-86q-11-11-11-28t11-28q11-11 28-11t28 11l57 57Zm0-320 142-142q12-12 28-11.5t28 12.5q11 12 11 28t-11 28L250-548q-12 12-28 12t-28-12l-86-86q-11-11-11-28t11-28q11-11 28-11t28 11l57 57Zm339 353q-17 0-28.5-11.5T520-320q0-17 11.5-28.5T560-360h280q17 0 28.5 11.5T880-320q0 17-11.5 28.5T840-280H560Zm0-320q-17 0-28.5-11.5T520-640q0-17 11.5-28.5T560-680h280q17 0 28.5 11.5T880-640q0 17-11.5 28.5T840-600H560Z" />
        </svg>
        <span>Filters</span>
        <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#e8eaed">
          <path
            d="M480-361q-8 0-15-2.5t-13-8.5L268-556q-11-11-11-28t11-28q11-11 28-11t28 11l156 156 156-156q11-11 28-11t28 11q11 11 11 28t-11 28L508-372q-6 6-13 8.5t-15 2.5Z" />
        </svg>
      </button>
      <ul class="sub-menu">
        <div>
          <li><a class="type-button" id="lecture-button" onclick="show_lectures()">Lectures</a></li>
          <li><a class="type-button" id="exam-button" onclick="show_exams()">Exams</a></li>
          <li><a class="type-button" id="midterm-button" onclick="show_midterms()">Midterms</a></li>
          <li><a class="type-button" id="test-button" onclick="show_tests()">Tests</a></li>
          <li><a class="type-button" id="worksheet-button" onclick="show_worksheets()">Worksheets</a></li>
        </div>
      </ul>
    </li>
    <li>
      <button onclick="toggleSubMenu(this)" class="dropdown-btn">
        <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#e8eaed">
          <path
            d="m221-313 142-142q12-12 28-11.5t28 12.5q11 12 11 28t-11 28L250-228q-12 12-28 12t-28-12l-86-86q-11-11-11-28t11-28q11-11 28-11t28 11l57 57Zm0-320 142-142q12-12 28-11.5t28 12.5q11 12 11 28t-11 28L250-548q-12 12-28 12t-28-12l-86-86q-11-11-11-28t11-28q11-11 28-11t28 11l57 57Zm339 353q-17 0-28.5-11.5T520-320q0-17 11.5-28.5T560-360h280q17 0 28.5 11.5T880-320q0 17-11.5 28.5T840-280H560Zm0-320q-17 0-28.5-11.5T520-640q0-17 11.5-28.5T560-680h280q17 0 28.5 11.5T880-640q0 17-11.5 28.5T840-600H560Z" />
        </svg>
        <span>Modules</span>
        <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#e8eaed">
          <path
            d="M480-361q-8 0-15-2.5t-13-8.5L268-556q-11-11-11-28t11-28q11-11 28-11t28 11l156 156 156-156q11-11 28-11t28 11q11 11 11 28t-11 28L508-372q-6 6-13 8.5t-15 2.5Z" />
        </svg>
      </button>
      <ul class="sub-menu">
        <div>
            <li class="first-year-module"><a href="#">Fundational Mathematics</a></li>
            <li class="first-year-module"><a href="#">DSA I</a></li>
            <li class="first-year-module"><a href="#">Digital Systems</a></li>
            <li class="first-year-module"><a href="#">Critical Thinking</a></li>
            <li class="first-year-module"><a href="#">English I&II</a></li>
            <li class="first-year-module"><a href="#">ITE</a></li>
            <li class="first-year-module"><a href="#">Linear Algebra</a></li>
            <li class="first-year-module"><a href="#">OOP</a></li>
            <li class="first-year-module"><a href="#">Calculus I/II</a></li>
            <li class="first-year-module"><a href="#">Stat and Proba</a></li>
            <li class="first-year-module"><a href="#">Intro to Linux</a></li>
            <li class="first-year-module"><a href="#">DSA II</a></li>
            
          <!--second year modules-->
            <li class="second-year-module"><a href="#">Databases</a></li>
            <li class="second-year-module"><a href="#">Analysis II</a></li>
            <li class="second-year-module"><a href="#">Mathematical Logic</a></li>
            <li class="second-year-module"><a href="#">Probability</a></li>
            <li class="second-year-module"><a href="#">Web Development</a></li>
            <li class="second-year-module"><a href="#">Intro to Business</a></li>
            <li class="second-year-module"><a href="#">Intro to AI</a></li>
            <li class="second-year-module"><a href="#">Theory of Computation</a></li>
            <li class="second-year-module"><a href="#">Operating Systems</a></li>
            <li class="second-year-module"><a href="#">Computer Architecture</a></li>
            <li class="second-year-module"><a href="#">Statistical Inference</a></li>
            <li class="second-year-module"><a href="#">Analysis III</a></li>
            <li class="second-year-module"><a href="#">Electronic Circuits Labs</a></li>
            <!--third year modules-->
            <li class="third-year-module"><a href="#">Data Mining</a></li>
            <li class="third-year-module"><a href="#">Operations Research</a></li>
            <li class="third-year-module"><a href="#">Stochastic Modelling and Simulation</a></li>
            <li class="third-year-module"><a href="#">Software Engineering</a></li>
            <li class="third-year-module"><a href="#">Networks and Protocols</a></li>
            <li class="third-year-module"><a href="#">Mobile Development</a></li>
            <li class="third-year-module"><a href="#">Entrepreneurship and Innovation</a></li>
            <li class="third-year-module"><a href="#">Machine Learning</a></li>
            <li class="third-year-module"><a href="#">Numerical Methods and Optimisation</a></li>
            <li class="third-year-module"><a href="#">TSA and Classification</a></li>
            <li class="third-year-module"><a href="#">Advanced Database</a></li>
            <li class="third-year-module"><a href="#">Computer and Network Security</a></li>
            <!--forth year modules-->
            <li class="forth-year-module"><a href="#">NLP (Natural Language Processing)</a></li>
            <li class="forth-year-module"><a href="#">Deep Learning</a></li>
            <li class="forth-year-module"><a href="#">HCI (Human-Computer Interaction)</a></li>
            <li class="forth-year-module"><a href="#">W.C. Networks & Systems</a></li>
            <li class="forth-year-module"><a href="#">Mobile Robotics</a></li>
            <li class="forth-year-module"><a href="#">AI & Ethics</a></li>
            <li class="forth-year-module"><a href="#">Topics in AI-Tech</a></li>
            <li class="forth-year-module"><a href="#">Computer Vision</a></li>
            <li class="forth-year-module"><a href="#">Big Data A.V.</a></li>
            <li class="forth-year-module"><a href="#">Reinforcement Learning</a></li>
            <li class="forth-year-module"><a href="#">Speech Processing</a></li>
            <li class="forth-year-module"><a href="#">High Performance Computing</a></li>
            <li class="forth-year-module"><a href="#">Enterprise Computing</a></li>
            <li class="forth-year-module"><a href="#">Academic Communication & Research</a></li>
        </div>
      </ul>
    </li>

    <li class="button-list">
      <div class="contribute-form-button-container">
        <a href="../../public/Contribute/contribute.php" class="my-button">
          <p>Contribute</p>
        </a>
      </div>
    </li>
  </ul>
</nav>