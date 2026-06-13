<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once '../config/database.php';
include_once '../models/Event.php';

$database = new Database();
$db = $database->getConnection();
$event = new Event($db);

$method = $_SERVER['REQUEST_METHOD'];

switch($method) {
    case 'GET':
        $tipo = isset($_GET['tipo']) ? $_GET['tipo'] : null;
        $status = isset($_GET['status']) ? $_GET['status'] : null;
        $data = isset($_GET['data']) ? $_GET['data'] : null;
        
        $result = $event->read($tipo, $status, $data);
        $num = $result->rowCount();
        
        if($num > 0) {
            $events_arr = array();
            while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
                extract($row);
                $event_item = array(
                    "id" => $id,
                    "tipo" => $tipo,
                    "titulo" => $titulo,
                    "descricao" => $descricao,
                    "localizacao" => $localizacao,
                    "provincia" => $provincia,
                    "data_ocorrencia" => $data_ocorrencia,
                    "status" => $status,
                    "imagem_base64" => $imagem_base64,
                    "created_at" => $created_at
                );
                array_push($events_arr, $event_item);
            }
            echo json_encode(array("success" => true, "data" => $events_arr));
        } else {
            echo json_encode(array("success" => true, "data" => array()));
        }
        break;
        
    case 'POST':
        $data = json_decode(file_get_contents("php://input"));
        
        if(
            !empty($data->tipo) &&
            !empty($data->titulo) &&
            !empty($data->descricao) &&
            !empty($data->localizacao) &&
            !empty($data->provincia) &&
            !empty($data->data_ocorrencia) &&
            !empty($data->status)
        ) {
            $event->tipo = $data->tipo;
            $event->titulo = $data->titulo;
            $event->descricao = $data->descricao;
            $event->localizacao = $data->localizacao;
            $event->provincia = $data->provincia;
            $event->data_ocorrencia = $data->data_ocorrencia;
            $event->status = $data->status;
            $event->imagem_base64 = $data->imagem_base64 ?? null;
            $event->created_by = $data->created_by ?? 1;
            
            if($event->create()) {
                echo json_encode(array("success" => true, "message" => "Evento criado com sucesso."));
            } else {
                echo json_encode(array("success" => false, "message" => "Não foi possível criar o evento."));
            }
        } else {
            echo json_encode(array("success" => false, "message" => "Dados incompletos."));
        }
        break;
        
    case 'PUT':
        $data = json_decode(file_get_contents("php://input"));
        $id = isset($_GET['id']) ? $_GET['id'] : die();
        
        $event->id = $id;
        $event->tipo = $data->tipo;
        $event->titulo = $data->titulo;
        $event->descricao = $data->descricao;
        $event->localizacao = $data->localizacao;
        $event->provincia = $data->provincia;
        $event->data_ocorrencia = $data->data_ocorrencia;
        $event->status = $data->status;
        $event->imagem_base64 = $data->imagem_base64 ?? null;
        
        if($event->update()) {
            echo json_encode(array("success" => true, "message" => "Evento atualizado com sucesso."));
        } else {
            echo json_encode(array("success" => false, "message" => "Não foi possível atualizar o evento."));
        }
        break;
        
    case 'DELETE':
        $id = isset($_GET['id']) ? $_GET['id'] : die();
        $event->id = $id;
        
        if($event->delete()) {
            echo json_encode(array("success" => true, "message" => "Evento eliminado com sucesso."));
        } else {
            echo json_encode(array("success" => false, "message" => "Não foi possível eliminar o evento."));
        }
        break;
        
    default:
        echo json_encode(array("success" => false, "message" => "Método não permitido."));
        break;
}
?>