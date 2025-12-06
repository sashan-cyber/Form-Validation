<?php
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

class FormValidator {
    private $errors = [];
    private $data = [];

    public function validate($postData) {
        // Name validation
        if (empty($postData['name'])) {
            $this->errors['name'] = "Name is required";
        } elseif (!preg_match("/^[a-zA-Z ]*$/", $postData['name'])) {
            $this->errors['name'] = "Only letters and spaces allowed";
        } elseif (strlen($postData['name']) < 2) {
            $this->errors['name'] = "Name must be at least 2 characters";
        } else {
            $this->data['name'] = trim($postData['name']);
        }

        // Email validation
        if (empty($postData['email'])) {
            $this->errors['email'] = "Email is required";
        } elseif (!filter_var($postData['email'], FILTER_VALIDATE_EMAIL)) {
            $this->errors['email'] = "Invalid email format";
        } else {
            $this->data['email'] = trim($postData['email']);
        }

        // Password validation
        if (empty($postData['password'])) {
            $this->errors['password'] = "Password is required";
        } elseif (strlen($postData['password']) < 8) {
            $this->errors['password'] = "Password must be at least 8 characters";
        } elseif (!preg_match("/[A-Z]/", $postData['password'])) {
            $this->errors['password'] = "Password must contain at least one uppercase letter";
        } elseif (!preg_match("/[0-9]/", $postData['password'])) {
            $this->errors['password'] = "Password must contain at least one number";
        } else {
            $this->data['password'] = $postData['password'];
        }

        // Confirm password validation
        if (empty($postData['confirm_password'])) {
            $this->errors['confirm_password'] = "Please confirm your password";
        } elseif ($postData['password'] !== $postData['confirm_password']) {
            $this->errors['confirm_password'] = "Passwords do not match";
        }

        // Age validation
        if (empty($postData['age'])) {
            $this->errors['age'] = "Age is required";
        } elseif (!is_numeric($postData['age'])) {
            $this->errors['age'] = "Age must be a number";
        } elseif ($postData['age'] < 16 || $postData['age'] > 100) {
            $this->errors['age'] = "Age must be between 16 and 100";
        } else {
            $this->data['age'] = intval($postData['age']);
        }

        // Gender validation
        if (empty($postData['gender'])) {
            $this->errors['gender'] = "Gender is required";
        } elseif (!in_array($postData['gender'], ['male', 'female', 'other'])) {
            $this->errors['gender'] = "Invalid gender selection";
        } else {
            $this->data['gender'] = $postData['gender'];
        }

        // Phone validation (optional)
        if (!empty($postData['phone'])) {
            if (!preg_match("/^[0-9]{10}$/", $postData['phone'])) {
                $this->errors['phone'] = "Phone number must be 10 digits";
            } else {
                $this->data['phone'] = $postData['phone'];
            }
        }

        // Course validation
        if (empty($postData['course'])) {
            $this->errors['course'] = "Course selection is required";
        } elseif (!in_array($postData['course'], ['computer_science', 'engineering', 'business', 'arts'])) {
            $this->errors['course'] = "Invalid course selection";
        } else {
            $this->data['course'] = $postData['course'];
        }

        // Interests validation
        if (empty($postData['interests'])) {
            $this->errors['interests'] = "Please select at least 2 interests";
        } elseif (count($postData['interests']) < 2) {
            $this->errors['interests'] = "Please select at least 2 interests";
        } else {
            $validInterests = ['programming', 'design', 'sports', 'music'];
            foreach ($postData['interests'] as $interest) {
                if (!in_array($interest, $validInterests)) {
                    $this->errors['interests'] = "Invalid interest selected";
                    break;
                }
            }
            $this->data['interests'] = $postData['interests'];
        }

        // Message validation (optional)
        if (!empty($postData['message'])) {
            if (strlen($postData['message']) > 500) {
                $this->errors['message'] = "Message must be less than 500 characters";
            } else {
                $this->data['message'] = trim($postData['message']);
            }
        }

        // Terms validation
        if (empty($postData['terms'])) {
            $this->errors['terms'] = "You must agree to the terms and conditions";
        }

        return empty($this->errors);
    }

    public function getErrors() {
        return $this->errors;
    }

    public function getData() {
        return $this->data;
    }
}

// Main processing logic
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $validator = new FormValidator();
    
    if ($validator->validate($_POST)) {
        $data = $validator->getData();
        
        // In a real application, you would save to database here
        // For this example, we'll redirect with success message
        
        $query = http_build_query([
            'success' => '1',
            'name' => $data['name']
        ]);
        
        header('Location: index.html?' . $query);
        exit();
    } else {
        $errors = $validator->getErrors();
        $data = $validator->getData();
        
        // Prepare query string with errors and previous input
        $queryParams = [];
        
        // Add previous input
        foreach ($data as $key => $value) {
            if (is_array($value)) {
                $queryParams[$key] = implode(',', $value);
            } else {
                $queryParams[$key] = $value;
            }
        }
        
        // Add errors
        foreach ($errors as $key => $error) {
            $queryParams[$key . '_error'] = $error;
        }
        
        $query = http_build_query($queryParams);
        header('Location: index.html?' . $query);
        exit();
    }
} else {
    // If not POST request, redirect to form
    header('Location: index.html');
    exit();
}
?>