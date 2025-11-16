<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST');
header('Access-Control-Allow-Headers: Content-Type');

define('SCORES_FILE', __DIR__ . '/scores.json');

function loadScores() {
    if (!file_exists(SCORES_FILE)) {
        file_put_contents(SCORES_FILE, json_encode([]));
        chmod(SCORES_FILE, 0666);
    }
    
    $content = file_get_contents(SCORES_FILE);
    $scores = json_decode($content, true);
    
    return is_array($scores) ? $scores : [];
}

function saveScores($scores) {
    usort($scores, function($a, $b) {
        return $b['score'] - $a['score'];
    });
    
    $scores = array_slice($scores, 0, 10);
    
    return file_put_contents(SCORES_FILE, json_encode($scores, JSON_PRETTY_PRINT));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = file_get_contents('php://input');
    $data = json_decode($input, true);
    
    if (!$data || !isset($data['action'])) {
        echo json_encode(['success' => false, 'error' => 'Invalid request']);
        exit;
    }
    
    if ($data['action'] === 'saveScore') {
        if (!isset($data['score']) || !isset($data['wave'])) {
            echo json_encode(['success' => false, 'error' => 'Missing score or wave']);
            exit;
        }
        
        $scores = loadScores();
        
        $newScore = [
            'score' => intval($data['score']),
            'wave' => intval($data['wave']),
            'date' => date('Y-m-d H:i:s'),
            'ip' => $_SERVER['REMOTE_ADDR'] ?? 'unknown'
        ];
        
        $scores[] = $newScore;
        
        if (saveScores($scores)) {
            echo json_encode([
                'success' => true,
                'message' => 'Score saved successfully'
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'error' => 'Failed to save score'
            ]);
        }
    } else {
        echo json_encode(['success' => false, 'error' => 'Unknown action']);
    }
    
} elseif ($_SERVER['REQUEST_METHOD'] === 'GET') {
    if (isset($_GET['action']) && $_GET['action'] === 'getScores') {
        $scores = loadScores();
        
        echo json_encode([
            'success' => true,
            'scores' => $scores
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'error' => 'Invalid action'
        ]);
    }
} else {
    echo json_encode([
        'success' => false,
        'error' => 'Method not allowed'
    ]);
}
?>
