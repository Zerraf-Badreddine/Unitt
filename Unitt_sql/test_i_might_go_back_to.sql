// Table Lectures {
//   lecture_id integer [pk]
//   user_id integer
//   university_id integer
//   year_id integer
//   module_id integer
//   file_link varchar
//   description text
//   submission_date timestamp [default: "current_timestamp"]
//   status varchar // e.g., Pending, Approved, Rejected
// }

// Ref: Lectures.user_id > users.id
// Ref: Lectures.university_id > university.ID_university
// Ref: Lectures.year_id > year.ID_year
// Ref: Lectures.module_id > modules_uh.ID_module


// Table Exams {
//   exam_id integer [pk]
//   user_id integer
//   university_id integer
//   year_id integer
//   module_id integer
//   file_link varchar
//   description text
//   submission_date timestamp [default: "current_timestamp"]
//   status varchar // e.g., Pending, Approved, Rejected
// }

// Ref: Exams.user_id > users.id
// Ref: Exams.university_id > university.ID_university
// Ref: Exams.year_id > year.ID_year
// Ref: Exams.module_id > modules_uh.ID_module

// Table Midterms {
//   midterm_id integer [pk]
//   user_id integer
//   university_id integer
//   year_id integer
//   module_id integer
//   file_link varchar
//   description text
//   submission_date timestamp [default: "current_timestamp"]
//   status varchar // e.g., Pending, Approved, Rejected
// }

// Ref: Midterms.user_id > users.id
// Ref: Midterms.university_id > university.ID_university
// Ref: Midterms.year_id > year.ID_year
// Ref: Midterms.module_id > modules_uh.ID_module

// Table Tests {
//   test_id integer [pk]
//   user_id integer
//   university_id integer
//   year_id integer
//   module_id integer
//   file_link varchar
//   description text
//   submission_date timestamp [default: "current_timestamp"]
//   status varchar // e.g., Pending, Approved, Rejected
// }

// Ref: Tests.user_id > users.id
// Ref: Tests.university_id > university.ID_university
// Ref: Tests.year_id > year.ID_year
// Ref: Tests.module_id > modules_uh.ID_module

// Table Worksheets {
//   worksheet_id integer [pk]
//   user_id integer
//   university_id integer
//   year_id integer
//   module_id integer
//   file_link varchar
//   description text
//   submission_date timestamp [default: "current_timestamp"]
//   status varchar // e.g., Pending, Approved, Rejected
// }

// Ref: Worksheets.user_id > users.id
// Ref: Worksheets.university_id > university.ID_university
// Ref: Worksheets.year_id > year.ID_year
// Ref: Worksheets.module_id > modules_uh.ID_module