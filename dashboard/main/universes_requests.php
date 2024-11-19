<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UniVerse Requests</title>
    <link rel="stylesheet" href="../assets/css/main/universe_requests.css">
    <link rel="stylesheet" href="../assets/css/main/main.css">
    <link rel="stylesheet" href="../assets/css/components/sidebar.css">
    <link rel="stylesheet" href="../assets/css/main/tables.css">

</head>

<div class="container">
    <?php include("../components/sidebar.php"); ?>
    <main class="content">
        <header>
            <h1 class="txt title">
                <i class="fa-solid fa-folder-plus"></i>
                <span>UniVerse Requests</span>
            </h1>
        </header>

        <section class="requests-list">
            <div class="search-filter">
                <input type="text" placeholder="Search users..." class="search-bar">
                <div class="filters">
                    <button class="btn filter-btn active">All</button>
                    <button class="btn filter-btn">Students</button>
                    <button class="btn filter-btn">Teachers</button>
                    <input type="date">
                </div>
            </div>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th colspan="7">
                                <h3>
                                    <i class="fa-solid fa-folder-plus"></i>
                                    <span>Contribute Requests</span>
                                </h3>
                            </th>
                        </tr>
                        <tr>
                            <th>User Info</th>
                            <th>Role</th>
                            <th>University</th>
                            <th>Year/Semester</th>
                            <th>Module</th>
                            <th>
                                <span>Date</span>
                                <button>
                                    <i class="fa-solid fa-sort-down"></i>
                                </button>
                            </th>
                            <th>Action</th>
                    </thead>
                    <tbody>

                        <tr>
                            <td>
                                <div class="user-info">
                                    <img class="profile-pic" src="https://placehold.co/60x60" alt="User Image">
                                    <div class="info">
                                        <div class="info-name">
                                            <a target="_blank" href="../../public/profile/Profile.php"
                                                class="name">Akram Khaled Belbakhouche</a>
                                        </div>
                                        <div class="email">
                                            <i class="fas fa-envelope"></i>
                                            <a href="mailto:akram.khaled.belbakhouche@ensia.edu.dz">send mail</a>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="role student">Student</div>
                            </td>
                            <td>
                                <div class="school">ENSIA</div>
                            </td>
                            <td>
                                <div class="y-s">2PC-1S</div>
                            </td>
                            <td class="module">
                                WebDev
                            </td>
                            <td>
                                <div class="date"><span>10/24/2024</span></div>
                            </td>
                            <td>
                                <div class="actions">
                                    <button class="btn accept">
                                        <i class="fa-regular fa-circle-check"></i>
                                        <span>Accept</span>
                                    </button>

                                    <button class="btn refuse">
                                        <i class="fa-regular fa-circle-check"></i>
                                        <span>Refuse</span>
                                    </button>
                                </div>
                            </td>
                        </tr>

                    </tbody>
                </table>

            </div>

        </section>

        <section class="handeled-requests-list">
            <div class="search-filter">
                <input type="text" placeholder="Search users..." class="search-bar">
                <div class="filters">
                    <button class="btn filter-btn active">All</button>
                    <button class="btn filter-btn">Students</button>
                    <button class="btn filter-btn">Teachers</button>
                    <input type="date">
                </div>
            </div>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th colspan="8">
                                <h3>
                                    <i class="fa-solid fa-folder-plus"></i>
                                    <span>Contribute Requests</span>
                                </h3>
                            </th>
                        </tr>
                        <tr>
                            <th>User Info</th>
                            <th>Role</th>
                            <th>University</th>
                            <th>Year/Semester</th>
                            <th>Module</th>
                            <th>
                                <span>Date</span>
                                <button>
                                    <i class="fa-solid fa-sort-down"></i>
                                </button>
                            </th>
                            <th>Action</th>
                            <th>Admin</th>
                    </thead>
                    <tbody>

                        <tr>
                            <td>
                                <div class="user-info">
                                    <img class="profile-pic" src="https://placehold.co/60x60" alt="User Image">
                                    <div class="info">
                                        <div class="info-name">
                                            <a target="_blank" href="../../public/profile/Profile.php"
                                                class="name">Akram Khaled Belbakhouche</a>
                                        </div>
                                        <div class="email">
                                            <i class="fas fa-envelope"></i>
                                            <a href="mailto:akram.khaled.belbakhouche@ensia.edu.dz">send mail</a>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="role student">Student</div>
                            </td>
                            <td>
                                <div class="school">ENSIA</div>
                            </td>
                            <td>
                                <div class="y-s">2PC-1S</div>
                            </td>
                            <td class="module">
                                WebDev
                            </td>
                            <td>
                                <div class="date"><span>10/24/2024</span></div>
                            </td>
                            <td>
                                <div class="actions refused">
                                    <i class="fa-regular fa-circle-xmark"></i> <span>Rejected</span>
                                </div>
                            </td>
                            <td>
                                <div class="admin">Akram</div>
                            </td>
                        </tr>

                    </tbody>
                </table>

            </div>

        </section>

    </main>
</div>
<script src="../assets/js/sidebar.js"></script>
<script src="../assets/js/filter.js"></script>
</body>

</html>