WEEK 2 WORKSHOP - STUDENT LEARNING RESOURCE PLATFORM
Module: 5CS045 Full Stack Web Development

FILES
-----
index.php       Main website, course data, foreach loops and page content.
functions.php   Four reusable PHP functions.
style.css       Website styling and responsive layout.
images/         Local SVG course illustrations.

HOW THIS PROJECT COMPLETES THE WORKSHOP
----------------------------------------
Task 1: This is a continuation-style Student Learning Resource Platform.
        Keep a copy of your Week 1 folder before replacing or merging files.

Task 2: Course data is stored in one PHP array. Each course has title,
        description, image, alt and category details. Cards are displayed
        using foreach.

Task 3:
        array_filter() is used by getCoursesByLevel() to show beginner courses.
        array_map() is used by getCourseSummaries() to create the course list.
        array_reduce() is used by getTotalWeeks() to calculate total study time.

Task 4: The four reusable functions are:
        formatDuration()
        getCoursesByLevel()
        getCourseSummaries()
        getTotalWeeks()

Task 5: The functions are stored in functions.php and loaded using
        require_once 'functions.php'; in index.php.

Task 6: Deployment command is shown below. Replace YOUR_USERNAME with your
        actual BIC student-server username.

RUN LOCALLY
-----------
1. Install PHP if it is not already installed.
2. Open a terminal in this project folder.
3. Run:

   php -S localhost:8000

4. Open this address in your browser:

   http://localhost:8000

IMPORTANT
---------
Do not open index.php by double-clicking it. PHP must run through a PHP server.

BIC SERVER DEPLOYMENT
---------------------
Open a terminal inside this project folder and run:

scp -P 50222 -r . YOUR_USERNAME@fullstack.bicnepal.edu.np:~/workshops/week2/

Replace YOUR_USERNAME with your assigned username. Follow the BIC Student
Guide if your account uses a different upload procedure.

NOTE ABOUT WEEK 1
-----------------
The Week 1 project folder was not attached with the Week 2 PDF. This package
provides a complete working LearnHub version that follows the Week 2 tasks.
If you have your original Week 1 folder, keep a backup and merge its content
if your tutor expects the exact same design.
