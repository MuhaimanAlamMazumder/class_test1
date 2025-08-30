<?php
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    
    $id = $_GET['id'] ?? null; 

    
    header('Content-Type: application/json');
    echo json_encode(['status' => 'success', 'data' => $data ?? 'No data found']);
}
?>

<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
   
    $name = $_POST['name'] ?? null; 
    
    

    header('Content-Type: application/json');
    echo json_encode(['status' => 'success', 'message' => 'Resource created/updated']);
}
?>

<?php
if ($_SERVER['REQUEST_METHOD'] === 'PUT') {
    
    parse_str(file_get_contents('php://input'), $_PUT); 

    $id = $_PUT['id'] ?? null;
    $new_value = $_PUT['new_value'] ?? null;

    
    header('Content-Type: application/json');
    echo json_encode(['status' => 'success', 'message' => 'Resource updated']);
}
?>

<?php
if ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
   
    $path_parts = explode('/', $_SERVER['REQUEST_URI']);
    $id = end($path_parts); 

    

    header('Content-Type: application/json');
    echo json_encode(['status' => 'success', 'message' => 'Resource deleted']);
}
?>