<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Form</title>
    <link rel="stylesheet" href="../../../assets/css/upload_form.css">
    <link rel="stylesheet" href="../../../assets/css/upload_form3.css">
    <link rel="stylesheet" href="../../../assets/css/upload_file.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
    <script defer src="https://kit.fontawesome.com/ad3152a4ce.js" crossorigin="anonymous"></script>
    <style>
        /* Add your custom styles here */
    </style>
</head>
<body>
    <div class="form-container">
        <div class="header">
            <div class="header-title-holder">
                <p>Upload a File</p>
            </div>
            <div class="exit-button">
                <form method="post">
                    <button type="submit" name="exit" class="exit"><i class="fa-solid fa-xmark"></i></button>
                </form>
            </div>
        </div>

        <!-- Step 1: File Information -->
        <div class="form-main" id="step1">
            <div class="form-main-text-container">
                <p>Choose Options</p>
            </div>

            <div class="dropdown">
                <label for="university">University</label>
                <input type="text" id="university" placeholder="Select University" autocomplete="off">
                <div class="dropdown-list" id="universityList">
                    <p>ENSIA</p>
                    <p>MIT</p>
                    <p>Harvard</p>
                    <p>Stanford</p>
                </div>
            </div>

            <div class="dropdown">
                <label for="year">Year</label>
                <input type="text" id="year" placeholder="Select Year" autocomplete="off">
                <div class="dropdown-list" id="yearList">
                    <p>1CP</p>
                    <p>2CP</p>
                    <p>3CP</p>
                    <p>4CP</p>
                    <p>5CP</p>
                </div>
            </div>
        </div>

        <!-- Step 2: Module Selection -->
        <div class="form-main" id="step2" style="display: none;">
            <div class="form-main-text-container">
                <p>Pick File Information</p>
            </div>

            <div class="dropdown">
                <label for="module">Module</label>
                <input type="text" id="module" placeholder="Select Module" autocomplete="off">
                <div class="dropdown-list" id="moduleList">
                    <p>DSA1</p>
                    <p>Foundational Mathematics</p>
                    <p>Digital systems</p>
                </div>
            </div>

            <div class="dropdown">
                <label for="semester">Semester</label>
                <input type="text" id="semester" placeholder="Select Semester" autocomplete="off">
                <div class="dropdown-list" id="semesterList">
                    <p>1ST</p>
                    <p>2ND</p>
                    <p>3RD</p>
                    <p>4TH</p>
                    <p>5TH</p>
                </div>
            </div>
        </div>

        <!-- Step 3: File Type Selection -->
        <div class="form-main" id="step3" style="display: none;">
            <div class="form-main-text-container">
                <p>Pick File Information</p>
            </div>

            <div class="dropdown">
                <label for="type">Type</label>
                <input type="text" id="type" placeholder="Select Type" autocomplete="off">
                <div class="dropdown-list" id="typeList">
                    <p>Lecture</p>
                    <p>Exam</p>
                    <p>Test</p>
                    <p>Worksheet</p>
                </div>
            </div>
        </div>

        <!-- Upload Step (Last) -->
        <div class="form-main" id="step4" style="display: none;">
            <div class="file-uploader-container">
                <div class="logo-fileselectioner">
                    <i class="fa-solid fa-upload"></i>
                    <div class="upload-text">
                        <p><span id="choose-file">choose a file</span> to upload</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Navigation Buttons -->
        <div class="button">
            <button id="previousButton" onclick="changeStep('previous')" style="display: none;">Previous</button>
            <button id="nextButton" onclick="changeStep('next')">Next</button>
        </div>
    </div>

    <!-- <script>
        // Keep track of the current step
        let currentStep = 1;

        // Show or hide steps based on the current step
        function showStep(step) {
            // Hide all steps
            for (let i = 1; i <= 4; i++) {
                document.getElementById('step' + i).style.display = 'none';
            }

            // Show the current step
            document.getElementById('step' + step).style.display = 'block';

            // Hide or show previous button based on the step
            document.getElementById('previousButton').style.display = step > 1 ? 'inline-block' : 'none';

            // Change the next button text if it's the last step
            document.getElementById('nextButton').innerText = step === 4 ? 'Submit' : 'Next';
        }

        // Change step on button click
        function changeStep(action) {
            if (action === 'next' && currentStep < 4) {
                currentStep++;
            } else if (action === 'previous' && currentStep > 1) {
                currentStep--;
            }

            showStep(currentStep);
        }

        // Initialize the form by showing the first step
        showStep(currentStep);
    </script> -->
</body>
</html>
