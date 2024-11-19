<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports</title>
    <link rel="stylesheet" href="../assets/css/main/reports.css">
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
                    <i class="fa-solid fa-flag"></i>
                    <span>Reports</span>
                </h1>
            </header>
            <section class="reports-list">
                <div class="search-filter">
                    <input type="text" placeholder="Search reports..." class="search-bar">
                    <div class="filters">
                        <select class="report-types">
                            <option value="" selected>All Reports</option>
                            <option value="report-1">Type2</option>
                            <option value="report-1">Type3</option>
                            <option value="report-1">Type4</option>
                            <option value="report-1">Type5</option>
                        </select>
                    </div>
                </div>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th colspan="6">
                                    <h3>
                                        <i class="fa-solid fa-triangle-exclamation"></i>
                                        <span>Reports List</span>
                                    </h3>
                                </th>
                            </tr>
                            <tr>
                                <th>Report Type</th>
                                <th>Reporter</th>
                                <th>Violater</th>
                                <th>Link</th>
                                <th>Date Time</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    <p class="report-type">Fake account</p>
                                </td>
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
                                    <a class="report-link" target="_blank"
                                        href="../../public/homepage/text-post-ex.php">
                                        <i class="fa-solid fa-eye"></i>
                                        <span>see</span>
                                    </a>
                                </td>
                                <td>
                                    <div class="date-time"><span>10/24/2024 23:02</span></d>
                                </td>
                                <td>
                                    <div class="actions">
                                        <button class="btn action">Actions</button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>

                </div>

                <div class="overlay">
                    <div class="actions-list-popup">
                        <i class="fa-solid fa-circle-xmark"></i>
                        <p>reporter / violator will be notyfied by email & notification with result
                            dending on action selection</p>

                        <form class="selections" action="#" method="post">
                            <div class="radio-group">
                                <input checked type="radio" id="no-violations" name="violation" value="no-violations">
                                <label for="no-violations">No violations</label>
                            </div>
                            <div class="radio-group">
                                <input type="radio" id="warning" name="violation" value="warning">
                                <label for="warning">Warning Violator</label>
                            </div>
                            <div class="radio-group">
                                <input type="radio" id="ban" name="violation" value="ban">
                                <label for="ban">Ban violator</label>
                            </div>

                            <div class="btn-submit">
                                <button type="submit">Done</button>
                            </div>
                        </form>
                    </div>
                </div>

            </section>

            <section class="handeled-reports-list">
                <div class="search-filter">
                    <input type="text" placeholder="Search reports..." class="search-bar">
                    <div class="filters">
                        <select class="report-types">
                            <option value="" selected>All Reports</option>
                            <option value="report-1">Type2</option>
                            <option value="report-1">Type3</option>
                            <option value="report-1">Type4</option>
                            <option value="report-1">Type5</option>
                        </select>
                    </div>
                </div>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th colspan="7">
                                    <h3>
                                        <i class="fa-solid fa-triangle-exclamation"></i>
                                        <span>Handeled Reports</span>
                                    </h3>
                                </th>
                            </tr>
                            <tr>
                                <th>Report Type</th>
                                <th>Reporter</th>
                                <th>Violater</th>
                                <th>Link</th>
                                <th>Date Time</th>
                                <th>Admin</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    <p class="report-type">Fake account</p>
                                </td>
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
                                    <a class="report-link" target="_blank"
                                        href="../../public/homepage/text-post-ex.php">
                                        <i class="fa-solid fa-eye"></i>
                                        <span>see</span>
                                    </a>
                                </td>
                                <td>
                                    <div class="date-time"><span>10/24/2024 23:02</span></d>
                                </td>
                                <td>
                                    <div class="actions">
                                        <span>Akram</span>
                                    </div>
                                </td>
                                <td>
                                    <span class="admin-action success">No violation</span>
                                </td>

                            </tr>

                            <tr>
                                <td>
                                    <p class="report-type">Fake account</p>
                                </td>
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
                                    <a class="report-link" target="_blank"
                                        href="../../public/homepage/text-post-ex.php">
                                        <i class="fa-solid fa-eye"></i>
                                        <span>see</span>
                                    </a>
                                </td>
                                <td>
                                    <div class="date-time"><span>10/24/2024 23:02</span></d>
                                </td>
                                <td>
                                    <div class="actions">
                                        <span>Akram</span>
                                    </div>
                                </td>
                                <td>
                                    <span class="admin-action warning">Warning</span>
                                </td>

                            </tr>

                            <tr>
                                <td>
                                    <p class="report-type">Fake account</p>
                                </td>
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
                                    <a class="report-link" target="_blank"
                                        href="../../public/homepage/text-post-ex.php">
                                        <i class="fa-solid fa-eye"></i>
                                        <span>see</span>
                                    </a>
                                </td>
                                <td>
                                    <div class="date-time"><span>10/24/2024 23:02</span></d>
                                </td>
                                <td>
                                    <div class="actions">
                                        <span>Akram</span>
                                    </div>
                                </td>
                                <td>
                                    <span class="admin-action danger">Banned</span>
                                </td>

                            </tr>
                        </tbody>
                    </table>

                </div>
            </section>

            <section class="reports-stats">
                <div class="search-filter">
                    <input type="text" placeholder="Search reports..." class="search-bar">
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
                                <th colspan="7">
                                    <h3>
                                        <i class="fa-solid fa-triangle-exclamation"></i>
                                        <span>Users Reports Stats</span>
                                    </h3>
                                </th>
                            </tr>
                            <tr>
                                <th>User Info</th>
                                <th>
                                    <span>Reports Made</span>
                                    <button>
                                        <i class="fa-solid fa-sort-down"></i>
                                    </button>
                                </th>
                                <th>
                                    <span>Reports Recieved</span>
                                    <button>
                                        <i class="fa-solid fa-sort-down"></i>
                                    </button>
                                </th>
                                <th>Date Time</th>
                                <th>Action</th>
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
                                    <span class="reports-made">0</span>
                                </td>
                                <td>
                                    <span class="reports-recieved">10</span>
                                </td>

                                <td>
                                    <div class="date-time"><span>10/24/2024 23:02</span></d>
                                </td>

                                <td>
                                    <div class="actions">
                                        <button class="btn action">Actions</button>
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

    <script>
        const actionsBtns = document.querySelectorAll('.actions .action');
        const overlay = document.querySelector('.overlay');
        const actionsPopup = document.querySelector('.actions-list-popup');

        actionsBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                overlay.style.display = 'block';
                actionsPopup.style.display = 'block';
            });
        });

        document.querySelector('.actions-list-popup i').addEventListener('click', () => {
            overlay.style.display = 'none';
            actionsPopup.style.display = 'none';
        });
    </script>
</body>

</html>