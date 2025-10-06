<?php
include 'dbconnect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $gender = $_POST['gender'];
    $course = $_POST['course'];
    $college = $_POST['college'];
    $comments = $_POST['comments'];

    // Insert data into database
    $sql = "INSERT INTO registrations (full_name, email, phone, gender, course, college, comments)
            VALUES ('$full_name', '$email', '$phone', '$gender', '$course', '$college', '$comments')";

    if ($conn->query($sql) === TRUE) {
        // Stylish success message with contact info
        echo "
        <div style='
            font-family: Arial, sans-serif; 
            display: flex; 
            justify-content: center; 
            align-items: center; 
            height: 100vh; 
            background: linear-gradient(135deg, #007bff, #00c6ff); 
            margin: 0;
        '>
            <div style='
                background: white; 
                padding: 40px; 
                border-radius: 15px; 
                box-shadow: 0 10px 30px rgba(0,0,0,0.3); 
                text-align: center;
                max-width: 500px;
            '>
                <h2 style='color: #007bff; margin-bottom: 20px;'>
                    <i class=\"fas fa-check-circle\"></i> Registration Successful!
                </h2>
                <p style='font-size: 16px; color: #333; line-height: 1.5;'>
                    Thank you for choosing <strong>Kaustuvtechs</strong> and filling up the form. 
                    Me, <strong>Kaustuv Karki</strong> and my team warmly welcome you to our institution.
                </p>
                <p style='font-size: 16px; color: #333; line-height: 1.5;'>
                    We will send you the timetable details related to your chosen course in your email.
                </p>
                <p style='font-size: 16px; color: #007bff; margin-top: 20px; font-weight: bold;'>
                    Contact us for further inquiry: <br> <i class='fas fa-phone'></i> 9848488118
                </p>
                <a href='index.html' style='
                    display: inline-block; 
                    margin-top: 25px; 
                    padding: 12px 25px; 
                    background: linear-gradient(90deg, #007bff, #00c6ff); 
                    color: white; 
                    text-decoration: none; 
                    border-radius: 8px; 
                    font-weight: bold;
                    transition: 0.3s;
                ' onmouseover='this.style.background=\"linear-gradient(90deg, #0056b3, #0091c2)\"' 
                  onmouseout='this.style.background=\"linear-gradient(90deg, #007bff, #00c6ff)\"'>
                    Back to Form
                </a>
            </div>
        </div>
        ";
    } else {
        echo "Error: " . $conn->error;
    }
}

$conn->close();
?>
