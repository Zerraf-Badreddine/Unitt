<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us</title>
    <link rel="stylesheet" href="../assets/css/contact.css">
    <link rel="stylesheet" href="../assets/css/footer.css" />
    <link rel="stylesheet" href="../assets/css/navbar.css" />
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap');
    </style>
        <link rel="stylesheet" href="../../public/assets/css/navbar.css" />
        <link rel="stylesheet" href="../assets/css/generalStyle.css" />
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
            <form>
                <div class="name-fields">
                    <input type="text" placeholder="First Name" class="input-field" required>
                    <input type="text" placeholder="Last Name" class="input-field" required>
                </div>
                <input type="tel" placeholder="Phone Number" class="input-field" required>
                <input type="email" placeholder="Email" class="input-field" required>
                <div class="textarea-container">
                    <textarea 
                        placeholder="Write your concern here" 
                        class="input-field textarea-field" 
                        required 
                        maxlength="300" 
                        oninput="updateCounter()"></textarea>
                    <span class="char-counter">300 characters remaining</span>
                </div>
                <button type="submit" class="submit-btn">Send your Email</button>
            </form>
        </div>
    </div>
    <div class="another_way">
        <div>OR send it directly from here</div>
        <div>
            <a href="mailto:example@gmail.com">
                <img src="../assets/img/gmail.png" alt="Email Icon">
            </a>
        </div>
    </div>
    <?php include '../components/footer.php'; ?>
    <script src="script.js"></script>
</body>

</html>