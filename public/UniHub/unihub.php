<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Unihub</title>
    <link rel="stylesheet" href="../assets/css/unihub.css" />

    <link
      rel="stylesheet"
      href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&icon_names=check"
    />
    <script type="text/javascript" src="javascript/unihub_dashboard.js" defer></script>
  </head>
  <body>
    <nav id="sidebar">
      <ul>
        <li>
          <span class="logo">UNIHub</span>
          <button onclick="toggleSidebar()" id="toggle-btn">
            <svg
              xmlns="http://www.w3.org/2000/svg"
              height="24px"
              viewBox="0 -960 960 960"
              width="24px"
              fill="#e8eaed"
            >
              <path
                d="m313-480 155 156q11 11 11.5 27.5T468-268q-11 11-28 11t-28-11L228-452q-6-6-8.5-13t-2.5-15q0-8 2.5-15t8.5-13l184-184q11-11 27.5-11.5T468-692q11 11 11 28t-11 28L313-480Zm264 0 155 156q11 11 11.5 27.5T732-268q-11 11-28 11t-28-11L492-452q-6-6-8.5-13t-2.5-15q0-8 2.5-15t8.5-13l184-184q11-11 27.5-11.5T732-692q11 11 11 28t-11 28L577-480Z"
              />
            </svg>
          </button>
        </li>
        <li>
          <a href="../homepage/homepage.php">
            <svg
              xmlns="http://www.w3.org/2000/svg"
              height="24px"
              viewBox="0 -960 960 960"
              width="24px"
              fill="#e8eaed"
            >
              <path
                d="M240-200h120v-200q0-17 11.5-28.5T400-440h160q17 0 28.5 11.5T600-400v200h120v-360L480-740 240-560v360Zm-80 0v-360q0-19 8.5-36t23.5-28l240-180q21-16 48-16t48 16l240 180q15 11 23.5 28t8.5 36v360q0 33-23.5 56.5T720-120H560q-17 0-28.5-11.5T520-160v-200h-80v200q0 17-11.5 28.5T400-120H240q-33 0-56.5-23.5T160-200Zm320-270Z"
              />
            </svg>
            <span>Home</span>
          </a>
        </li>
        <li>
          <button onclick="openPopup()" class="dropdown-btn">
            <svg
              xmlns="http://www.w3.org/2000/svg"
              height="24px"
              viewBox="0 -960 960 960"
              width="24px"
              fill="#e8eaed"
            >
              <path
                d="M520-640v-160q0-17 11.5-28.5T560-840h240q17 0 28.5 11.5T840-800v160q0 17-11.5 28.5T800-600H560q-17 0-28.5-11.5T520-640ZM120-480v-320q0-17 11.5-28.5T160-840h240q17 0 28.5 11.5T440-800v320q0 17-11.5 28.5T400-440H160q-17 0-28.5-11.5T120-480Zm400 320v-320q0-17 11.5-28.5T560-520h240q17 0 28.5 11.5T840-480v320q0 17-11.5 28.5T800-120H560q-17 0-28.5-11.5T520-160Zm-400 0v-160q0-17 11.5-28.5T160-360h240q17 0 28.5 11.5T440-320v160q0 17-11.5 28.5T400-120H160q-17 0-28.5-11.5T120-160Zm80-360h160v-240H200v240Zm400 320h160v-240H600v240Zm0-480h160v-80H600v80ZM200-200h160v-80H200v80Zm160-320Zm240-160Zm0 240ZM360-280Z"
              />
            </svg>
            <span>Universities</span>
          </button>
        </li>
        <li>
          <button class="dropdown-btn">
            <img
              src="../assets/img/ensia-new-logo-1-e1677764094479.png"
              width="24px"
              height="24px"
              draggable="false"
            />
            <span>ENSIA</span>
          </button>
        </li>
        <li>
          <button onclick="toggleSubMenu(this)" class="dropdown-btn">
            <svg
              xmlns="http://www.w3.org/2000/svg"
              height="24px"
              viewBox="0 -960 960 960"
              width="24px"
              fill="#e8eaed"
            >
              <path
                d="M160-160q-33 0-56.5-23.5T80-240v-480q0-33 23.5-56.5T160-800h207q16 0 30.5 6t25.5 17l57 57h320q33 0 56.5 23.5T880-640v400q0 33-23.5 56.5T800-160H160Zm0-80h640v-400H447l-80-80H160v480Zm0 0v-480 480Zm400-160v40q0 17 11.5 28.5T600-320q17 0 28.5-11.5T640-360v-40h40q17 0 28.5-11.5T720-440q0-17-11.5-28.5T680-480h-40v-40q0-17-11.5-28.5T600-560q-17 0-28.5 11.5T560-520v40h-40q-17 0-28.5 11.5T480-440q0 17 11.5 28.5T520-400h40Z"
              />
            </svg>
            <span>Categories</span>
            <svg
              xmlns="http://www.w3.org/2000/svg"
              height="24px"
              viewBox="0 -960 960 960"
              width="24px"
              fill="#e8eaed"
            >
              <path
                d="M480-361q-8 0-15-2.5t-13-8.5L268-556q-11-11-11-28t11-28q11-11 28-11t28 11l156 156 156-156q11-11 28-11t28 11q11 11 11 28t-11 28L508-372q-6 6-13 8.5t-15 2.5Z"
              />
            </svg>
          </button>
          <ul class="sub-menu show">
            <div>
              <li><a href="#">1CP</a></li>
              <li><a href="#">2CP</a></li>
              <li><a href="#">3CP</a></li>
              <li><a href="#">4CP</a></li>
              <li><a href="#">5CP</a></li>
            </div>
          </ul>
        </li>
        <li>
          <button onclick="toggleSubMenu(this)" class="dropdown-btn">
            <svg
              xmlns="http://www.w3.org/2000/svg"
              height="24px"
              viewBox="0 -960 960 960"
              width="24px"
              fill="#e8eaed"
            >
              <path
                d="m221-313 142-142q12-12 28-11.5t28 12.5q11 12 11 28t-11 28L250-228q-12 12-28 12t-28-12l-86-86q-11-11-11-28t11-28q11-11 28-11t28 11l57 57Zm0-320 142-142q12-12 28-11.5t28 12.5q11 12 11 28t-11 28L250-548q-12 12-28 12t-28-12l-86-86q-11-11-11-28t11-28q11-11 28-11t28 11l57 57Zm339 353q-17 0-28.5-11.5T520-320q0-17 11.5-28.5T560-360h280q17 0 28.5 11.5T880-320q0 17-11.5 28.5T840-280H560Zm0-320q-17 0-28.5-11.5T520-640q0-17 11.5-28.5T560-680h280q17 0 28.5 11.5T880-640q0 17-11.5 28.5T840-600H560Z"
              />
            </svg>
            <span>Filters</span>
            <svg
              xmlns="http://www.w3.org/2000/svg"
              height="24px"
              viewBox="0 -960 960 960"
              width="24px"
              fill="#e8eaed"
            >
              <path
                d="M480-361q-8 0-15-2.5t-13-8.5L268-556q-11-11-11-28t11-28q11-11 28-11t28 11l156 156 156-156q11-11 28-11t28 11q11 11 11 28t-11 28L508-372q-6 6-13 8.5t-15 2.5Z"
              />
            </svg>
          </button>
          <ul class="sub-menu">
            <div>
              <li><a href="#">Lectures</a></li>
              <li><a href="#">Worksheets</a></li>
              <li><a href="#">Courses</a></li>
              <li><a href="#">Exams</a></li>
            </div>
          </ul>
        </li>
        <li class="button-list">
          <div class="contribute-form-button-container">
            <a href="upload_form/options_section/fill_info1.html" class="my-button"><p>Contribute</p></a>
          </div>
        </li>
      </ul>
    </nav>
    <main>
      <div class="content-wrapper">
        <!-- Modules Section -->
        <section class="modules-section">
          <h2>Modules</h2>
          <div class="scroll-container">
            <div class="card">
              <img
                src="../assets/img/Screenshot 2024-10-25 222954.png"
                alt="Module 1"
              />
              <div class="text-holder">
                <p>Foundational Mathematics</p>
              </div>
            </div>
            <div class="card">
              <img src="../assets/img/dsa1.png" alt="Module 2" />
              <div class="text-holder">
                <p>DSA1</p>
              </div>
            </div>
            <div class="card">
              <img src="module2.jpg" alt="Module 2" />
              <div class="text-holder">
                <p>Module 2</p>
              </div>
            </div>
            <div class="card">
              <img src="module2.jpg" alt="Module 2" />
              <div class="text-holder">
                <p>Module 2</p>
              </div>
            </div>
            <div class="card">
              <img src="module2.jpg" alt="Module 2" />
              <div class="text-holder">
                <p>Module 2</p>
              </div>
            </div>
            <div class="card">
              <img src="module2.jpg" alt="Module 2" />
              <div class="text-holder">
                <p>Module 2</p>
              </div>
            </div>
            <div class="card">
              <img src="module2.jpg" alt="Module 2" />
              <div class="text-holder">
                <p>Module 2</p>
              </div>
            </div>
            <div class="card">
              <img src="module2.jpg" alt="Module 2" />
              <div class="text-holder">
                <p>Module 2</p>
              </div>
            </div>
            <div class="card">
              <img src="module2.jpg" alt="Module 2" />
              <div class="text-holder">
                <p>Module 2</p>
              </div>
            </div>
            <div class="card">
              <img src="module2.jpg" alt="Module 2" />
              <div class="text-holder">
                <p>Module 2</p>
              </div>
            </div>
            <div class="card">
              <img src="module2.jpg" alt="Module 2" />
              <div class="text-holder">
                <p>Module 2</p>
              </div>
            </div>
            <div class="card">
              <img src="module2.jpg" alt="Module 2" />
              <div class="text-holder">
                <p>Module 2</p>
              </div>
            </div>
            <!-- Additional module cards here -->
          </div>
        </section>

        <!-- Lectures Section -->
        <section class="lectures-section">
          <h2>Lectures</h2>
          <div class="scroll-container">
            <div class="card">
              <img src="module2.jpg" alt="Module 2" />
              <div class="text-holder">
                <p>Lecture 1</p>
              </div>
            </div>
            <div class="card">
              <img src="module2.jpg" alt="Module 2" />
              <div class="text-holder">
                <p>Lecture 2</p>
              </div>
            </div>
            <!-- Additional lecture cards here -->
          </div>
        </section>
        <section class="Exams-section">
          <h2>Exams</h2>
          <div class="scroll-container">
            <div class="card">
              <img src="module2.jpg" alt="Module 2" />
              <div class="text-holder">
                <p>S01-Exam</p>
              </div>
            </div>
            <div class="card">
              <img src="module2.jpg" alt="Module 2" />
              <div class="text-holder">
                <p>S02-Exam</p>
              </div>
            </div>
            <!-- Additional lecture cards here -->
          </div>
        </section>
        <section class="Midterms-section">
          <h2>Midterms</h2>
          <div class="scroll-container">
            <div class="card">
              <img src="module2.jpg" alt="Module 2" />
              <div class="text-holder">
                <p>S01-Midterm</p>
              </div>
            </div>
            <div class="card">
              <img src="module2.jpg" alt="Module 2" />
              <div class="text-holder">
                <p>S02-Midterm</p>
              </div>
            </div>
            <!-- Additional lecture cards here -->
          </div>
        </section>
        <section class="Midterms-section">
          <h2>Tests</h2>
          <div class="scroll-container">
            <div class="card">
              <img src="module2.jpg" alt="Module 2" />
              <div class="text-holder">
                <p>Test 1</p>
              </div>
            </div>
            <div class="card">
              <img src="module2.jpg" alt="Module 2" />
              <div class="text-holder">
                <p>Test 2</p>
              </div>
            </div>
            <div class="card">
              <img src="module2.jpg" alt="Module 2" />
              <div class="text-holder">
                <p>Test 3</p>
              </div>
            </div>
            <!-- Additional lecture cards here -->
          </div>
        </section>

        <!-- Repeat the structure for worksheets, exams, and tests -->
      </div>
    </main>
  </body>
</html>
