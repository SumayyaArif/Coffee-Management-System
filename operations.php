<?php
session_start();
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (isset($_POST['name'], $_POST['email'], $_POST['password']) && !isset($_POST['action'])) {
        $name = $_POST['name'];
        $email = $_POST['email'];
        $password = $_POST['password'];

        if (!empty($name) && !empty($email) && !empty($password)) {
            $sql = "INSERT INTO customer (name, email, password) VALUES ('$name', '$email', '$password')";
            $result = mysqli_query($conn, $sql);

            if ($result) {
                echo "<script>
                    // Clear cart on successful signup
                    localStorage.removeItem('cart');
                    console.log('Cart cleared after successful signup!');
                    alert('Signup successful! Please login.');
                    window.location.href = 'login.html';
                </script>";
            } else {
                echo "<script>
                    alert('Signup failed! Try again.');
                    window.location.href = 'signup.html';
                </script>";
            }
        } else {
            echo "<script>
                alert('Please fill all fields!');
                window.location.href = 'signup.html';
            </script>";
        }

    }

    elseif (isset($_POST['email'], $_POST['password'])) {
        $email = $_POST['email'];
        $password = $_POST['password'];

        if (!empty($email) && !empty($password)) {
            $sql = "SELECT * FROM customer WHERE email='$email' AND password='$password'";
            $result = mysqli_query($conn, $sql);

           if (mysqli_num_rows($result) == 1) {
              $row = mysqli_fetch_assoc($result);
              $_SESSION['Id'] = $row['Id'];  
              echo "<script>
              sessionStorage.setItem('customer_id', '{$row['Id']}');  // Store in browser session storage
              alert('Login successful!');
              window.location.href = 'index.html';
              </script>";
            }

            else {
                echo "<script>
                    alert('Invalid email or password!');
                    window.location.href = 'login.html';
                </script>";
            }
        } else {
            echo "<script>
                alert('Please enter email and password!');
                window.location.href = 'login.html';
            </script>";
        }
    }

    else {
        echo "<script>
            alert('Invalid form data!');
            window.location.href = 'login.html';
        </script>";
    }

} else {
    echo "<script>
        alert('Invalid request method!');
        window.location.href = 'login.html';
    </script>";
}

$conn->close();
?>
