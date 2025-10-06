<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Kaustuvtechs - Course Registration</title>
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        /* Body and background */
        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            height: 100vh;
            background: 
                url('https://images.unsplash.com/photo-1518770660439-4636190af475?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&q=80&w=1080') no-repeat center center fixed;
            background-size: cover;
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
        }

        /* Brand at top right */
        .brand {
            position: absolute;
            top: 20px;
            right: 30px;
            font-size: 24px;
            font-weight: bold;
            color: #00c6ff;
            text-shadow: 0 0 5px #007bff, 0 0 10px #00c6ff;
            display: flex;
            align-items: center;
            gap: 8px;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        /* Form card */
        form {
            background: rgba(255, 255, 255, 0.95);
            padding: 30px 40px;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.4);
            width: 400px;
            position: relative;
            z-index: 2;
        }

        h2 { 
            text-align: center; 
            color: #333;
            margin-bottom: 20px;
        }

        .input-group {
            position: relative;
            margin: 15px 0;
        }

        .input-group i {
            position: absolute;
            left: 10px;
            top: 50%;
            transform: translateY(-50%);
            color: #007bff;
        }

        input, select, textarea {
            width: 100%;
            padding: 12px 12px 12px 35px;
            margin: 5px 0;
            border: 1px solid #ccc;
            border-radius: 8px;
            outline: none;
            font-size: 14px;
        }

        input:focus, select:focus, textarea:focus {
            border-color: #007bff;
            box-shadow: 0 0 5px rgba(0,123,255,0.5);
        }

        button {
            background: linear-gradient(90deg, #007bff, #00c6ff);
            color: white;
            border: none;
            padding: 12px;
            width: 100%;
            cursor: pointer;
            border-radius: 8px;
            font-size: 16px;
            transition: 0.3s;
        }

        button:hover { 
            background: linear-gradient(90deg, #0056b3, #0091c2);
        }

        label {
            font-weight: bold;
            margin-top: 10px;
            display: block;
            color: #555;
        }

        /* Optional: small responsive */
        @media (max-width: 450px) {
            form {
                width: 90%;
                padding: 20px;
            }
            .brand {
                font-size: 20px;
            }
        }
    </style>
</head>
<body>

    <!-- Brand top right -->
    <div class="brand"><i class="fas fa-desktop"></i> Kaustuvtechs</div>

    <form action="submit.php" method="POST">
        <h2><i class="fas fa-graduation-cap"></i> Course Registration</h2>

        <div class="input-group">
            <i class="fas fa-user"></i>
            <input type="text" name="full_name" placeholder="Full Name" required>
        </div>

        <div class="input-group">
            <i class="fas fa-envelope"></i>
            <input type="email" name="email" placeholder="Email" required>
        </div>

        <div class="input-group">
            <i class="fas fa-phone"></i>
            <input type="text" name="phone" placeholder="Phone Number" required>
        </div>

        <label>Gender:</label>
        <div class="input-group">
            <i class="fas fa-venus-mars"></i>
            <select name="gender" required>
                <option value="">Select Gender</option>
                <option>Male</option>
                <option>Female</option>
                <option>Other</option>
            </select>
        </div>

        <label>Choose Course:</label>
        <div class="input-group">
            <i class="fas fa-book"></i>
            <select name="course" required>
                <option value="">Select Course</option>
                <option>Machine Learning</option>
                <option>Web Development</option>
                <option>Graphic Design</option>
                <option>Digital Electronics</option>
            </select>
        </div>

        <div class="input-group">
            <i class="fas fa-school"></i>
            <input type="text" name="college" placeholder="College/Institution" required>
        </div>

        <div class="input-group">
            <i class="fas fa-comment"></i>
            <textarea name="comments" placeholder="Comments (optional)"></textarea>
        </div>

        <button type="submit"><i class="fas fa-paper-plane"></i> Submit</button>
    </form>
</body>
</html>
