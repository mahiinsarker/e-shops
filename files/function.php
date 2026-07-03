
<?php

require_once __DIR__ . '/Zebra_Image.php';



if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
define('BASE_URL', 'http://localhost:8080/e-shop');
$conn = new mysqli('localhost', 'root', '', 'e-shop');



function create_thumb() {

    ini_set('memory_limit', '-1');

    $source = "uploads/1.jpg";
    $target = "uploads/2.jpg";   // PNG → JPG better

    $image = new \stefangabos\Zebra_Image\Zebra_Image();

    $image->auto_handle_exif_orientation = false;
    $image->source_path = $source;
    $image->target_path = $target;
    $image->preserve_aspect_ratio = true;
    $image->enlarge_smaller_images = true;
    $image->preserve_time = true;
    $image->image_type = IMAGETYPE_JPEG;

    $image->jpeg_quality = 70;

    $width  = 100;
    $height = 100;

    if (!$image->resize($width, $height, ZEBRA_IMAGE_CROP_CENTER)) {

        echo "<h3 style='color:red'>Thumbnail Failed!</h3>";
        echo "<pre>";
        print_r($image->error);
        echo "</pre>";

        return false;

    } else {

        echo "<h3 style='color:green'>Thumbnail Created!</h3>";
        return $target;

    }
}

function upload_images($files){
    ini_set('memory_limit', '512M');
if ($files == null || empty($files)){
    return [];
}

$uploaded_images = array();

foreach ($files as $file) {
    print_r($file);

    if 
    (
        isset($file['name']) &&
        isset($file['type']) &&
        isset($file['tmp_name']) &&
        isset($file['error']) &&
        isset($file ['size'])
        
        
    ) {
        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        $file_name = time() ."_".rand(100000,1000000)."." . $ext;
        $destination = 'uploads/' . $file_name;
        $res = move_uploaded_file($file['tmp_name'], $destination);
        if (!$res){
            continue;
        }

        $img['src'] = $destination;
        $uploaded_images[] = $img;
       
    }  
}
   return $uploaded_images; 
}



function url($path = "/"){
    return BASE_URL.$path;
}

function proctected_area() {
    if(!isset($_SESSION['users'])) {
        alert('warning', 'UnAuthoraize access, Login Before you proceed.');
        header('Location: login.php');
        die();
    }
}

function logout() {
    if(isset($_SESSION['users'])){
        unset($_SESSION['users']);
    } 
    alert('success', 'Logout Successfully.');
    header('Location: login.php');
    die();


    }


function is_logged_in() {
    if(isset($_SESSION['users'])) {
        return true;
    } else {
        return false;
    }
}

function alert($type, $message){
    $_SESSION['alert']['type'] = $type;
    $_SESSION['alert']['message'] = $message;
}

function login_user($email, $password){
    global $conn;

    $email = $conn->real_escape_string($email);

    $sql = "SELECT * FROM users WHERE email = '{$email}' LIMIT 1";
    $res = $conn->query($sql);

    if($res && $res->num_rows == 1){
        $row = $res->fetch_assoc();

        if(password_verify($password, $row['password'])){
            // ✅ এখানে সেশন সেট করবো
            $_SESSION['users'] = [
                'id'         => $row['id'],
                'first_name' => $row['first_name'], // টেবিলে যদি 'name' থাকে, তো এখানে বদলাবে
                'email'      => $row['email']
            ];
            return true;
        }
    }

    return false;
}


function text_input($data) {
    $name = isset($data['name']) ? $data['name'] : "";
    $attributes = isset($data['attributes']) ? $data['attributes'] : "";
    $value = "";
    $error = "";
    $error_text = "";

    if(isset($_SESSION['from']['value'][$name])){
        $value = $_SESSION['from']['value'][$name];
    }

    if(isset($_SESSION['from']['error'][$name])){
        $error = $_SESSION['from']['error'][$name];
        $error_text = '<div class="form-text text-danger">'.$error.'</div>';
    }

    $label = isset($data['label']) ? $data['label'] : $name;

    if(isset($data['value'])){
        $value = $data['value'];
    }

    return '
    <label class="form-label text-capitalize" for="'.$name.'">'.$label.'</label>
    <input name="'.$name.'" value="'.$value.'" class="form-control" type="text" id="'.$name.'" placeholder="'.$name.'" '.$attributes.'>
    '.$error_text;
    
}



?>
