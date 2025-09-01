<?php
class ChatController {
    public function handleRequest() {
        $message = $_POST['message'] ?? '';
        $config = include __DIR__ . '/../config/config.php';

        $response = "Desculpe, não entendi sua pergunta. Pode tentar de outra forma?";

        if (!empty($message)) {
            if (!empty($config['OPENAI_API_KEY'])) {
                // IA com OpenAI (pseudo-código)
                $response = $this->askOpenAI($message, $config['OPENAI_API_KEY']);
            } else {
                // Respostas fixas como fallback
                if (stripos($message, 'produto') !== false) {
                    $response = "Você pode procurar produtos na aba 'Pesquisa de Produtos'.";
                } elseif (stripos($message, 'pedido') !== false) {
                    $response = "Seu histórico de compras está disponível em 'Meus Pedidos'.";
                } else {
                    $response = "Estou aqui para ajudar! Tente perguntar sobre produtos, pedidos ou pagamento.";
                }
            }
        }

        echo json_encode(['reply' => $response]);
    }

    private function askOpenAI($message, $apiKey) {
        // Aqui iria chamada real para API OpenAI
        return "Resposta gerada pela IA para: " . $message;
    }
}
