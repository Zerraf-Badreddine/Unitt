<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Requests</title>
    <link rel="stylesheet" href="../assets/css/main/register_requests.css">
    <link rel="stylesheet" href="../assets/css/main/main.css">
    <link rel="stylesheet" href="../assets/css/components/sidebar.css">
    <link rel="stylesheet" href="../assets/css/main/tables.css">
</head>

<body>
    <div class="container">
        <?php include("../components/sidebar.php"); ?>
        <main class="content">
            <header>
                <h1 class="txt title">
                    <i class="fa-solid fa-user-plus"></i>
                    <span>Registration Requests</span>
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
                                <th colspan="8">
                                    <h3>
                                        <i class="fa-solid fa-user-plus"></i>
                                        <span>Register Requests</span>
                                    </h3>
                                </th>
                            </tr>
                            <tr>
                                <th>First Name</th>
                                <th>Last Name</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>School</th>
                                <th>
                                    <span>Date</span>
                                    <button>
                                        <i class="fa-solid fa-sort-down"></i>
                                    </button>
                                </th>
                                <th>Concern</th>
                                <th>Action</th>
                        </thead>
                        <tbody>

                            <tr>
                                <td>Akram</td>
                                <td>Belbakhouche</td>
                                <td>
                                    <a href="mailto:akram.khaled.belbakhouche@ensia.edu.dz">
                                        <i class="fas fa-envelope"></i>
                                        <span>send mail</span>
                                    </a>
                                </td>
                                <td>
                                    <div class="role student">Student</div>
                                </td>
                                <td>
                                    <div class="school">ENSIA</div>
                                </td>
                                <td>
                                    <div class="date"><span>10/24/2024</span></div>
                                </td>
                                <td class="concern">
                                    Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem
                                    Ipsum has been the industry's standard dummy text ever since the 1500s, when an
                                    unknown printer took a galley of type and scrambled it to make a type specimen book.
                                    It has survived not only five centuries, but also the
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
                                <th colspan="9">
                                    <h3>
                                        <i class="fa-solid fa-clock-rotate-left"></i>
                                        <span>Handeled Register Requests</span>
                                    </h3>
                                </th>
                            </tr>
                            <tr>
                                <th>First Name</th>
                                <th>Last Name</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>School</th>
                                <th>
                                    <span>Date</span>
                                    <button>
                                        <i class="fa-solid fa-sort-down"></i>
                                    </button>
                                </th>
                                <th>Concern</th>
                                <th>Action</th>
                                <th>Admin</th>
                        </thead>
                        <tbody>

                            <tr>
                                <td>Akram</td>
                                <td>Belbakhouche</td>
                                <td>
                                    <a href="mailto:akram.khaled.belbakhouche@ensia.edu.dz">
                                        <i class="fas fa-envelope"></i>
                                        <span>send mail</span>
                                    </a>
                                </td>
                                <td>
                                    <div class="role student">Student</div>
                                </td>
                                <td>
                                    <div class="school">ENSIA</div>
                                </td>
                                <td>
                                    <div class="date"><span>10/24/2024</span></d>
                                </td>
                                <td class="concern">
                                    Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem
                                    Ipsum has been the industry's standard dummy text ever since the 1500s, when an
                                    unknown printer took a galley of type and scrambled it to make a type specimen book.
                                    It has survived not only five centuries, but also the
                                </td>
                                <td>
                                    <div class="actions accepted">
                                        <i class="fa-regular fa-circle-check"></i>
                                        <span>Accepted</span>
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