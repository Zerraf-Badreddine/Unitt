<?php 
include '../../private/db_connection.php';
session_start();
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us</title>
    <link rel="stylesheet" href="../assets/css/generalStyle.css" />
    <link rel="stylesheet" href="../assets/css/contact.css">
    <link rel="icon" href="../assets/img/unitt_logo_white.png" type="image/png">
    <link rel="stylesheet" href="../assets/css/footer.css" />
    <link rel="stylesheet" href="../assets/css/navbar.css" />
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap');
    </style>
    <link rel="stylesheet" href="../../public/assets/css/navbar.css" />
    <script src="https://kit.fontawesome.com/ad3152a4ce.js" crossorigin="anonymous"></script>
</head>

<body>
    <?php include '../components/navbar.php'; ?>
    <div class="contact-container">
        <div class="contact-info">
            <div class="Werehere">
                <span class="line1">We're</span><br>
                <span class="line2">Here<span class="span_excla">!</span>
            </div>

            <p>We'd love to hear from you</p>
            <img src="../assets/img/undraw_mailbox_re_dvds 1.svg" alt="Contact Icon" class="contact-image">
        </div>
        <div class="contact-form">
            <!-- <form method="post" action="../../private/send_email.php" novalidate> -->
            <form id="formpost" novalidate>

                <div class="name-fields">
                    <input type="text" id="first_name" name="first_name" placeholder="First Name" class="input-field">
                    <input type="text" id="last_name" name="last_name" placeholder="Last Name" class="input-field">
                </div>
                <div class="names-error">
                    <i class="error fa-solid fa-triangle-exclamation"></i>
                    <p>Please First Name and Last Name</p>
                </div>
                <div class="first-name-error">
                    <i class="error fa-solid fa-triangle-exclamation"></i>
                    <p>Fill First Name Correctly</p>
                </div>

                <div class="last-name-error">
                    <i class="error fa-solid fa-triangle-exclamation"></i>
                    <p>Fill Last Name Correctly</p>
                </div>

                <input type="tel" id="phone_number" name="phone_number" placeholder="Phone Number" class="input-field">
                <div class="phone-number-error">
                    <i class="error fa-solid fa-triangle-exclamation"></i>
                    <p>Fill Phone Number Correctly</p>
                </div>
                <input type="email" id="sender_email" name="sender_email" placeholder="Email" class="input-field">
                <div class="email-error">
                    <i class="error fa-solid fa-triangle-exclamation"></i>
                    <p>Fill Email Correctly</p>
                </div>

                <div class="textarea-container">
                    <textarea id="sender_message" name="sender_message" placeholder="Write your concern here" class="input-field textarea-field" maxlength="250"
                        oninput="updateCounter()"></textarea>
                    <span class="char-counter">250 characters remaining</span>
                </div>
                <div class="textarea-error">
                    <i class="error fa-solid fa-triangle-exclamation"></i>
                    <p>Please write at least 50 characters</p>
                </div>
                <button type="submit" class="submit-btn">Send your Email</button>
            </form>
        </div>
    </div>
    <!-- <div class="first-name-error">
        <i class="error fa-solid fa-triangle-exclamation"></i>
        <p>First Name is Required</p>
    </div>
    <div class="last-name-error">
        <i class="error fa-solid fa-triangle-exclamation"></i>
        <p>Last Name is Required</p>
    </div>
    <div class="phone-error">
        <i class="error fa-solid fa-triangle-exclamation"></i>
        <p>Phone Number is Required</p>
    </div>
    <div class="email-error">
        <i class="error fa-solid fa-triangle-exclamation"></i>
        <p>Email is Required</p>
    </div>
    <div class="textarea-error">
        <i class="error fa-solid fa-triangle-exclamation"></i>
        <p>At least 50 char</p>
    </div> -->
    <div id="background-blur-container" class="background-blur"></div>
    <div class="email-succeed">
        <div class="exit-container">
            <i class="close-popup fa-solid fa-xmark"></i>
        </div>
        <div class="email-container">
            <i class="email-check-icon fa-solid fa-envelope-circle-check"></i>
            <p id="email-black-text">Your email was sent.</p>
            <p id="email-white-text">you have succesfully sent us an email, we will get in touch as soon as possible!</p>
        </div>
    </div>
    <div class="email-fails">
        <div class="exit-container">
            <i class="close-fail-popup fa-solid fa-xmark"></i>
        </div>
        <div class="email-container">
            <i class="triangle fa-solid fa-triangle-exclamation"></i>
            <p id="email-black-text">Your email was not sent.</p>
            <p id="email-white-text">Please try again, if the issue persists make sure to <a href="../Contact_Us/contact.php">contact us.</a></p>
        </div>
    </div>
    <div class="another_way">
        <div>OR send it directly from here</div>
        <div>
            <a href="mailto:unitt.contact.sup@gmail.com">
                <img src="../assets/img/gmail.png" alt="Email Icon">
            </a>
        </div>
    </div>
    <?php include '../components/footer.php'; ?>
    <script src="../assets/js/contact.js"></script>
</body>

</html>







