-- Create table `year`
CREATE TABLE year (
  ID_year INT AUTO_INCREMENT PRIMARY KEY,  -- Primary Key with auto-increment for unique IDs
  university_id INT,                       -- Foreign key reference to the `university` table
  year_name VARCHAR(255)                    -- Year name, assuming a reasonable string length
);



-- Create table `modules_uh`
CREATE TABLE modules_uh (
  ID_module INT AUTO_INCREMENT PRIMARY KEY,  -- Primary Key with auto-increment for unique IDs
  module_name VARCHAR(255),                   -- Module name, assuming a reasonable string length
  year_id INT NOT NULL                        -- Foreign key reference to the `year` table, must not be NULL
);


-- Create table `content`
CREATE TABLE content (
  ID_content INT AUTO_INCREMENT PRIMARY KEY,             -- Primary Key with auto-increment for unique IDs
  module_id INT NOT NULL,                                 -- Foreign key reference to `modules_uh`
  content_type ENUM('Lecture', 'Exam', 'Midterm', 'Test', 'Worksheet') NOT NULL,  -- Allowed types of content
  title VARCHAR(255) NOT NULL,                           -- Title of the content
  file BLOB,                                             -- File associated with the content
  upload_date DATETIME DEFAULT CURRENT_TIMESTAMP,        -- Date and time of upload, defaults to the current timestamp
  description TEXT                                       -- Optional description of the content
);



-- Create table `contributions`
CREATE TABLE contributions (
  ID_univ_req INT AUTO_INCREMENT PRIMARY KEY,             -- Primary Key with auto-increment for unique IDs
  user_id INT DEFAULT NULL,                               -- Foreign key reference to `USER.USERID`, nullable
  university_id INT NOT NULL,                             -- Foreign key reference to `UNIVERSITY.UNIVERSITY_ID`
  year_id INT NOT NULL,                                   -- Foreign key reference to `year.ID_year`
  module_id INT NOT NULL,                                 -- Foreign key reference to `modules_uh.ID_module`
  content_type ENUM('Lecture', 'Exam', 'Midterm', 'Test', 'Worksheet') NOT NULL,  -- Allowed content types
  uploaded_file BLOB NOT NULL,                       -- File link associated with the contribution
  description TEXT,                                       -- Optional description
  submission_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,    -- Date and time of submission
  is_handled ENUM('pending','accepted','refused') DEFAULT 'pending'                       -- Status of the contribution (Pending by default)
);



-- Create table `contact_messages`
CREATE TABLE contact_messages (
  message_id INT AUTO_INCREMENT PRIMARY KEY,             -- Primary Key with auto-increment for unique IDs
  user_id INT DEFAULT NULL,                              -- Nullable Foreign key reference to `USER.USERID`
  first_name VARCHAR(100) NOT NULL,                     -- First name of the sender
  last_name VARCHAR(100) NOT NULL,                      -- Last name of the sender
  phone_number VARCHAR(10) NOT NULL,                             -- Optional phone number
  email VARCHAR(255) NOT NULL,                          -- Email address of the sender
  message TEXT NOT NULL,                                -- The actual message content
  submission_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP   -- Submission date, defaults to current timestamp
);


ALTER TABLE UNIVERSITY AUTO_INCREMENT = 1;


ALTER TABLE UNIVERSITY
ADD UNIVERSITY_FULL_NAME VARCHAR(255) NOT NULL UNIQUE;







  ID_univ_req INT AUTO_INCREMENT PRIMARY KEY,             -- Primary Key with auto-increment for unique IDs
  user_id INT DEFAULT NULL,                               -- Foreign key reference to `USER.USERID`, nullable
  university_id INT NOT NULL,                             -- Foreign key reference to `UNIVERSITY.UNIVERSITY_ID`
  year_id INT NOT NULL,                                   -- Foreign key reference to `year.ID_year`
  module_id INT NOT NULL,                                 -- Foreign key reference to `modules_uh.ID_module`
  content_type ENUM('Lecture', 'Exam', 'Midterm', 'Test', 'Worksheet') NOT NULL,  -- Allowed content types
  uploaded_file BLOB NOT NULL,                       -- File link associated with the contribution
  description TEXT,                                       -- Optional description
  submission_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,    -- Date and time of submission
  is_handled ENUM('pending','accepted','refused') DEFAULT 'pending'                       -- Status of the contribution (Pending by default)

  the user_id is set to our user id (use session global variable) if its empty then we just set it to empty because a non logged in can submit
  university_id is retreived from the selected university which corresponds to UNIVERSITY_NAME column from UNIVERSITY (so we know the id from the name)
  year_id is known from the selected year which is year_name from year table (we know year_id from year_name)
  module_id is known from the selected module which is module_name from module_uh table
  content_type from selected type
  uploaded_file from the selected file to upload
  description from the textarea 
  is_handled by default pending so we dont need to insert it so is timestamp