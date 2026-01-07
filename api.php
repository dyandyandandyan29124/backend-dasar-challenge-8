<?php 
// api.php 
header('Content-Type: application/json'); 

if (isset($_GET['endpoint'])) { 
    $endpoint = $_GET['endpoint']; 
    
    switch ($endpoint) { 
        case 'time': 
            echo json_encode([ 
                "status" => "success", 
                "time" => date('Y-m-d H:i:s') 
            ]); 
            break; 
            
        case 'hello': 
            $name = isset($_GET['name']) ? $_GET['name'] : "Guest"; 
            echo json_encode([ 
                "status" => "success", 
                "message" => "Hello, $name!" 
            ]); 
            break; 
            
        default: 
        echo json_encode([ 
            "status" => "error", 
            "message" => "Invalid endpoint" 
        ]);
         break; 
    } 
} else { 
    echo json_encode([ 
        "status" => "error", 
        "message" => "Parameter endpoint diperlukan" 
    ]); 
} 
?>