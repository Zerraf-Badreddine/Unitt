<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Users</title>
    <link rel="stylesheet" href="../assets/css/main/users.css">
    <link rel="stylesheet" href="../assets/css/main/main.css">
    <link rel="stylesheet" href="../assets/css/main/tables.css">
    <link rel="stylesheet" href="../assets/css/components/sidebar.css">
</head>

<body>
    <div class="container">
        <?php include("../components/sidebar.php"); ?>
        <main class="content">
            <header>
                <h1 class="txt title">
                    <i class="fa-solid fa-user"></i>
                    <span>Users</span>
                </h1>
            </header>
            <section class="users-list">
                <div class="search-filter">
                    <input type="text" placeholder="Search users..." class="search-bar">
                    <div class="filters">
                        <button class="btn filter-btn active">All</button>
                        <button class="btn filter-btn">Students</button>
                        <button class="btn filter-btn">Teachers</button>
                    </div>
                </div>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th colspan="3">
                                    <h3>
                                        <i class="fas fa-user"></i>
                                        <span>Users List</span>
                                    </h3>
                                </th>
                            </tr>
                            <tr>
                                <th>User Info</th>
                                <th>Role</th>
                                <th>Actions</th>
                            </tr>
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
                                    <div class="role">student</div>
                                </td>
                                <td>
                                    <div class="actions">
                                        <button class="btn notification">Notify</button>
                                        <button class="btn ban">Ban</button>
                                        <button class="btn delete">Delete</button>
                                    </div>
                                </td>
                            </tr>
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
                                    <div class="role">student</div>
                                </td>
                                <td>
                                    <div class="actions">
                                        <button class="btn notification">Notify</button>
                                        <button class="btn ban">Ban</button>
                                        <button class="btn delete">Delete</button>
                                    </div>
                                </td>
                            </tr>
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
                                    <div class="role">student</div>
                                </td>
                                <td>
                                    <div class="actions">
                                        <button class="btn notification">Notify</button>
                                        <button class="btn ban">Ban</button>
                                        <button class="btn delete">Delete</button>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="user-info">
                                        <img class="profile-pic" src="https://placehold.co/60x60" alt="User Image">
                                        <div class="info">
                                            <div class="info-name">
                                                <a target="_blank" href="../../public/profile/Profile.php"
                                                    class="name">Kerai Yacine</a>
                                            </div>
                                            <div class="email">
                                                <i class="fas fa-envelope"></i>
                                                <a href="mailto:ycine.kerai@ensia.edu.dz">send mail</a>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="role">teacher</div>
                                </td>
                                <td>
                                    <div class="actions">
                                        <button class="btn notification">Notify</button>
                                        <button class="btn ban">Ban</button>
                                        <button class="btn delete">Delete</button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="banned-users-list">
                <div class="search-filter">
                    <input type="text" placeholder="Search banned users..." class="search-bar">
                    <div class="filters">
                        <button class="btn filter-btn active">All</button>
                        <button class="btn filter-btn">Students</button>
                        <button class="btn filter-btn">Teachers</button>
                    </div>
                </div>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th colspan="4">
                                    <h3>
                                        <i class="fas fa-ban"></i>
                                        <span>Banned Users List</span>
                                    </h3>
                                </th>
                            </tr>
                            <tr>
                                <th>User Info</th>
                                <th>Role</th>
                                <th>Notes</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    <div class="user-info">
                                        <img class="profile-pic" src="https://placehold.co/60x60" alt="User Image">
                                        <div class="info">
                                            <div class="info-name">
                                                <a target="_blank" href="../../public/profile/Profile.php"
                                                    class="name">Belbakhouche Akram Khaled</a>
                                            </div>
                                            <div class="email">
                                                <i class="fas fa-envelope"></i>
                                                <a href="mailto:akram.khaled.belbakhouche@ensia.edu.dz">send mail</a>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="role">student</div>
                                </td>
                                <td>
                                    <div class="notes">
                                        Spams unethical posts
                                    </div>
                                </td>
                                <td>
                                    <div class="actions">
                                        <button class="btn ban">Unban</button>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="user-info">
                                        <img class="profile-pic" src="https://placehold.co/60x60" alt="User Image">
                                        <div class="info">
                                            <div class="info-name">
                                                <a target="_blank" href="../../public/profile/Profile.php"
                                                    class="name">Kerai Yacine</a>
                                            </div>
                                            <div class="email">
                                                <i class="fas fa-envelope"></i>
                                                <a href="mailto:ycine.kerai@ensia.edu.dz">send mail</a>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="role">student</div>
                                </td>
                                <td>
                                    <div class="notes">
                                        Spams unethical posts
                                    </div>
                                </td>
                                <td>
                                    <div class="actions">
                                        <button class="btn ban">Unban</button>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="user-info">
                                        <img class="profile-pic" src="https://placehold.co/60x60" alt="User Image">
                                        <div class="info">
                                            <div class="info-name">
                                                <a target="_blank" href="../../public/profile/Profile.php"
                                                    class="name">Kerai Yacine</a>
                                            </div>
                                            <div class="email">
                                                <i class="fas fa-envelope"></i>
                                                <a href="mailto:ycine.kerai@ensia.edu.dz">send mail</a>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="role">student</div>
                                </td>
                                <td>
                                    <div class="notes">
                                        Spams unethical posts
                                    </div>
                                </td>
                                <td>
                                    <div class="actions">
                                        <button class="btn ban">Unban</button>
                                    </div>
                                </td>
                            </tr>

                            <tr>
                                <td>
                                    <div class="user-info">
                                        <img class="profile-pic" src="https://placehold.co/60x60" alt="User Image">
                                        <div class="info">
                                            <div class="info-name">
                                                <a target="_blank" href="../../public/profile/Profile.php"
                                                    class="name">Kerai Yacine</a>
                                            </div>
                                            <div class="email">
                                                <i class="fas fa-envelope"></i>
                                                <a href="mailto:ycine.kerai@ensia.edu.dz">send mail</a>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="role">student</div>
                                </td>
                                <td>
                                    <div class="notes">
                                        Spams unethical posts
                                    </div>
                                </td>
                                <td>
                                    <div class="actions">
                                        <button class="btn ban">Unban</button>
                                    </div>
                                </td>
                            </tr>

                            <tr>
                                <td>
                                    <div class="user-info">
                                        <img class="profile-pic" src="https://placehold.co/60x60" alt="User Image">
                                        <div class="info">
                                            <div class="info-name">
                                                <a target="_blank" href="../../public/profile/Profile.php"
                                                    class="name">Kerai Yacine</a>
                                            </div>
                                            <div class="email">
                                                <i class="fas fa-envelope"></i>
                                                <a href="mailto:ycine.kerai@ensia.edu.dz">send mail</a>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="role">student</div>
                                </td>
                                <td>
                                    <div class="notes">
                                        Spams unethical posts
                                    </div>
                                </td>
                                <td>
                                    <div class="actions">
                                        <button class="btn ban">Unban</button>
                                    </div>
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