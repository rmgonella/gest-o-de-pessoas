<?php
require_once __DIR__ . '/../lib/db.php';

function sendJSON($data, $code=200){
  http_response_code($code);
  header('Content-Type: application/json; charset=utf-8');
  echo json_encode($data);
  exit;
}

function getInput(){
  $input = json_decode(file_get_contents('php://input'), true);
  if(!$input) $input = $_POST;
  return $input ?: [];
}

function handlePessoas($method, $id){
  // CORS (ajuste origin em produção)
  header('Access-Control-Allow-Origin: *');
  header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
  header('Access-Control-Allow-Headers: Content-Type');
  if($method === 'OPTIONS') sendJSON(['ok'=>true]);

  $pdo = getPDO();

  if($method === 'GET'){
    if($id){
      $stmt = $pdo->prepare('SELECT * FROM pessoas WHERE id = ?');
      $stmt->execute([(int)$id]);
      $row = $stmt->fetch(PDO::FETCH_ASSOC);
      if(!$row) sendJSON(['error'=>'Not found'],404);
      sendJSON($row);
    }
    // busca opcional por q
    $q = $_GET['q'] ?? '';
    if($q){
      $stmt = $pdo->prepare('SELECT * FROM pessoas WHERE nome LIKE ? ORDER BY id DESC');
      $stmt->execute(["%$q%"]);
    } else {
      $stmt = $pdo->query('SELECT * FROM pessoas ORDER BY id DESC');
    }
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    sendJSON($rows);
  }

  $input = getInput();

  if($method === 'POST'){
    if(empty($input['nome']) || empty($input['cpf'])) sendJSON(['error'=>'nome e cpf são obrigatórios'],422);
    // simples validação de formato de CPF (apenas máscara)
    if(!preg_match('/^[0-9\.\-\s]{11,14}$/', $input['cpf'])) {
      // aceita com ou sem pontuação
      // não é validação de dígitos, apenas formato
    }
    try{
      $stmt = $pdo->prepare('INSERT INTO pessoas (nome, cpf, idade) VALUES (:nome, :cpf, :idade)');
      $stmt->execute([
        ':nome'=>$input['nome'],
        ':cpf'=>$input['cpf'],
        ':idade'=>isset($input['idade']) && $input['idade'] !== '' ? (int)$input['idade'] : null
      ]);
      sendJSON(['id'=>$pdo->lastInsertId()],201);
    } catch(PDOException $e){
      if($e->errorInfo[1] == 1062){
        sendJSON(['error'=>'CPF já cadastrado'],409);
      }
      sendJSON(['error'=>$e->getMessage()],500);
    }
  }

  if($method === 'PUT'){
    if(!$id) sendJSON(['error'=>'id required'],422);
    if(empty($input['nome']) || empty($input['cpf'])) sendJSON(['error'=>'nome e cpf são obrigatórios'],422);
    try{
      $stmt = $pdo->prepare('UPDATE pessoas SET nome=:nome, cpf=:cpf, idade=:idade WHERE id=:id');
      $stmt->execute([
        ':nome'=>$input['nome'],
        ':cpf'=>$input['cpf'],
        ':idade'=>isset($input['idade']) && $input['idade'] !== '' ? (int)$input['idade'] : null,
        ':id'=> (int)$id
      ]);
      sendJSON(['updated'=>$stmt->rowCount()]);
    } catch(PDOException $e){
      sendJSON(['error'=>$e->getMessage()],500);
    }
  }

  if($method === 'DELETE'){
    if(!$id) sendJSON(['error'=>'id required'],422);
    $stmt = $pdo->prepare('DELETE FROM pessoas WHERE id = ?');
    $stmt->execute([(int)$id]);
    sendJSON(['deleted'=>$stmt->rowCount()]);
  }

  sendJSON(['error'=>'Method not allowed'],405);
}
