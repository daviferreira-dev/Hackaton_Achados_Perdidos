<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teste API Hackathon - Listar, Criar e Atualizar Itens</title>
    <style>
        body {
            background-color: #1a202c;
            color: #e2e8f0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 20px;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
        }
        header {
            text-align: center;
            margin-bottom: 30px;
        }
        h1 {
            color: #63b3ed;
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 8px;
        }
        input, textarea, select {
            width: 100%;
            padding: 10px;
            border-radius: 5px;
            border: 1px solid #4a5568;
            background: #2d3748;
            color: #e2e8f0;
        }
        button {
            padding: 10px 20px;
            background: #4299e1;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin-right: 10px;
            margin-bottom: 10px;
        }
        button:hover {
            background: #3182ce;
        }
        .results {
            margin-top: 20px;
            background: #2d3748;
            padding: 20px;
            border-radius: 5px;
            overflow-x: auto;
        }
        pre {
            white-space: pre-wrap;
            word-wrap: break-word;
        }
        .location-status {
            display: flex;
            align-items: center;
            margin-top: 10px;
            padding: 10px;
            background: #2d3748;
            border-radius: 5px;
            border: 1px solid #4a5568;
        }
        .location-data {
            margin-left: 10px;
            flex-grow: 1;
        }
        .location-icon {
            font-size: 24px;
        }
        .buttons-container {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 20px;
        }
        .success {
            color: #68d391;
        }
        .warning {
            color: #faf089;
        }
        .error {
            color: #fc8181;
        }
        .info {
            color: #63b3ed;
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1>Teste API Hackathon</h1>
            <p>Interface para listar, buscar, criar e atualizar itens</p>
        </header>

        <!-- Formulário para criar um novo item -->
        <form id="create-item-form">
            <div class="form-group">
                <label for="name">Nome do Item:</label>
                <input type="text" id="name" placeholder="Digite o nome do item" required>
            </div>
            <div class="form-group">
                <label for="description">Descrição:</label>
                <textarea id="description" placeholder="Digite a descrição do item" required></textarea>
            </div>
            <div class="form-group">
                <label for="status">Status do Item:</label>
                <select id="status" required>
                    <option value="">Selecione o status</option>
                    <option value="FOUND">Encontrado</option>
                    <option value="LOST">Perdido</option>
                </select>
            </div>
            <div class="form-group">
                <label for="photo">Foto:</label>
                <input type="file" id="photo" accept="image/*" required>
            </div>
            
            <div class="form-group">
                <label>Localização:</label>
                <div class="location-status">
                    <div class="location-icon">📍</div>
                    <div class="location-data" id="location-info">
                        Clique no botão para obter a localização
                    </div>
                </div>
                <div class="buttons-container">
                    <button type="button" onclick="getLocation()">Obter Localização</button>
                    <button type="button" onclick="clearLocation()" class="warning">Limpar Localização</button>
                </div>
            </div>
            
            <button type="submit">Criar Item</button>
        </form>

        <hr>

        <!-- Formulário para listar e buscar itens -->
        <div class="form-group">
            <label for="authToken">Token de Autenticação:</label>
            <input type="text" id="authToken" placeholder="Digite o token">
        </div>

        <div class="form-group">
            <label for="itemId">ID do Item (para busca específica):</label>
            <input type="text" id="itemId" placeholder="Digite o ID do item">
        </div>

        <div class="buttons-container">
            <button onclick="getItems()">Listar Todos os Itens</button>
            <button onclick="getItem()">Buscar Item Específico</button>
        </div>

        <hr>

        <!-- Formulário para atualizar um item -->
        <form id="update-item-form">
            <div class="form-group">
                <label for="updateItemId">ID do Item:</label>
                <input type="text" id="updateItemId" placeholder="Digite o ID do item" required>
            </div>
            <div class="form-group">
                <label for="updateName">Novo Nome do Item:</label>
                <input type="text" id="updateName" placeholder="Digite o novo nome do item">
            </div>
            <div class="form-group">
                <label for="updateDescription">Nova Descrição:</label>
                <textarea id="updateDescription" placeholder="Digite a nova descrição do item"></textarea>
            </div>
            <div class="form-group">
                <label for="updateStatus">Novo Status:</label>
                <select id="updateStatus">
                    <option value="">Selecione o status</option>
                    <option value="FOUND">Encontrado</option>
                    <option value="LOST">Perdido</option>
                </select>
            </div>
            <button type="submit">Atualizar Item</button>
        </form>

        <div class="results">
            <pre id="output">Os resultados aparecerão aqui...</pre>
        </div>
    </div>

    <script>
        const API_URL = 'http://hackathon.tecnologia.ws/api';
        const authTokenElement = document.getElementById('authToken');
        const itemIdElement = document.getElementById('itemId');
        const outputElement = document.getElementById('output');
        
        // Variável para armazenar a localização atual
        let currentLocation = null;

        // Função para obter headers (com autenticação se disponível)
        function getHeaders(includeJsonContentType = false) {
            const token = authTokenElement ? authTokenElement.value.trim() : '';
            const headers = {};
            
            if (token) {
                headers['Authorization'] = `Bearer ${token}`;
            }
            
            if (includeJsonContentType) {
                headers['Content-Type'] = 'application/json';
            }
            
            return headers;
        }

        // Função para exibir resultados
        function displayResult(data, status = '') {
            outputElement.textContent = typeof data === 'object' ? JSON.stringify(data, null, 2) : data;
        }

        // Função para tratar erros
        function handleError(error) {
            console.error('Erro:', error);
            displayResult(`Erro na requisição: ${error.message}`);
        }

        // Função para obter a localização em tempo real
        function getLocation() {
            const locationInfo = document.getElementById('location-info');
            
            if (!navigator.geolocation) {
                locationInfo.innerHTML = '<span class="error">Geolocalização não é suportada pelo seu navegador</span>';
                return;
            }
            
            locationInfo.innerHTML = '<span class="warning">Obtendo localização...</span>';
            
            navigator.geolocation.getCurrentPosition(
                (position) => {
                    currentLocation = {
                        latitude: position.coords.latitude,
                        longitude: position.coords.longitude,
                        accuracy: position.coords.accuracy
                    };
                    
                    locationInfo.innerHTML = `
                        <span class="success">Localização obtida com sucesso!</span><br>
                        Latitude: ${currentLocation.latitude.toFixed(6)}<br>
                        Longitude: ${currentLocation.longitude.toFixed(6)}<br>
                        Precisão: ±${currentLocation.accuracy.toFixed(2)} metros
                    `;
                },
                (error) => {
                    let errorMessage;
                    switch(error.code) {
                        case error.PERMISSION_DENIED:
                            errorMessage = "Permissão de localização negada pelo usuário";
                            break;
                        case error.POSITION_UNAVAILABLE:
                            errorMessage = "Informações de localização não disponíveis";
                            break;
                        case error.TIMEOUT:
                            errorMessage = "Tempo limite excedido ao obter localização";
                            break;
                        default:
                            errorMessage = "Erro desconhecido ao obter localização";
                    }
                    locationInfo.innerHTML = `<span class="error">${errorMessage}</span>`;
                    currentLocation = null;
                },
                {
                    enableHighAccuracy: true,
                    timeout: 10000,
                    maximumAge: 60000
                }
            );
        }

        // Função para limpar a localização
        function clearLocation() {
            currentLocation = null;
            document.getElementById('location-info').innerHTML = 'Localização limpa. Clique no botão para obter a localização';
        }

        // Função para listar todos os itens
        async function getItems() {
            outputElement.textContent = 'Carregando...';
            try {
                const response = await fetch(`${API_URL}/items`, {
                    method: 'GET',
                    headers: getHeaders()
                });
                if (!response.ok) {
                    throw new Error(`Erro HTTP: ${response.status}`);
                }
                const data = await response.json();
                displayResult(data);
            } catch (error) {
                handleError(error);
            }
        }

        // Função para buscar um item específico
        async function getItem() {
            const id = itemIdElement.value.trim();
            if (!id) {
                displayResult('Por favor, informe um ID para buscar.');
                return;
            }
            outputElement.textContent = 'Carregando...';
            try {
                const response = await fetch(`${API_URL}/items/${id}`, {
                    method: 'GET',
                    headers: getHeaders()
                });
                if (!response.ok) {
                    throw new Error(`Erro HTTP: ${response.status}`);
                }
                const data = await response.json();
                displayResult(data);
            } catch (error) {
                handleError(error);
            }
        }

        // Função para criar um novo item
        document.getElementById('create-item-form').addEventListener('submit', async (event) => {
            event.preventDefault();

            const name = document.getElementById('name').value;
            const description = document.getElementById('description').value;
            const status = document.getElementById('status').value;
            const photoFile = document.getElementById('photo').files[0];

            if (!photoFile) {
                alert('Por favor, selecione uma foto.');
                return;
            }

            if (!status) {
                alert('Por favor, selecione o status do item.');
                return;
            }

            const formData = new FormData();
            formData.append('name', name);
            formData.append('description', description);
            formData.append('status', status);
            formData.append('photo', photoFile);
            
            // Adicionar localização se disponível
            if (currentLocation) {
                formData.append('latitude', currentLocation.latitude.toString());
                formData.append('longitude', currentLocation.longitude.toString());
            }

            try {
                const response = await fetch(`${API_URL}/items`, {
                    method: 'POST',
                    headers: getHeaders(),
                    body: formData,
                });

                if (!response.ok) {
                    throw new Error(`Erro ao criar o item: ${response.status}`);
                }

                const newItem = await response.json();
                console.log('Item criado com sucesso:', newItem);
                alert('Item cadastrado com sucesso!');
                document.getElementById('create-item-form').reset(); // Limpa o formulário
                clearLocation(); // Limpa a localização
                getItems(); // Atualiza a lista
            } catch (error) {
                console.error('Erro ao criar o item:', error);
                alert('Ocorreu um erro ao cadastrar o item.');
            }
        });

        // Função para atualizar um item existente (PATCH)
        document.getElementById('update-item-form').addEventListener('submit', async (event) => {
            event.preventDefault();

            const itemId = document.getElementById('updateItemId').value.trim();
            const name = document.getElementById('updateName').value;
            const description = document.getElementById('updateDescription').value;
            const status = document.getElementById('updateStatus').value;

            // Verificar se pelo menos um campo foi preenchido
            if (!name && !description && !status) {
                alert('Por favor, preencha pelo menos um campo para atualizar (nome, descrição ou status).');
                return;
            }

            // Verificar se o ID do item foi fornecido
            if (!itemId) {
                alert('Por favor, informe o ID do item que deseja atualizar.');
                return;
            }

            // Criar objeto com apenas os campos preenchidos
            const updateData = {};
            if (name) updateData.name = name;
            if (description) updateData.description = description;
            if (status) updateData.status = status;

            try {
                const response = await fetch(`${API_URL}/items/${itemId}`, {
                    method: 'PATCH',
                    headers: getHeaders(true), // Inclui o Content-Type: application/json
                    body: JSON.stringify(updateData)
                });

                if (!response.ok) {
                    throw new Error(`Erro ao atualizar o item: ${response.status}`);
                }

                const updatedItem = await response.json();
                console.log('Item atualizado com sucesso:', updatedItem);
                displayResult(updatedItem);
                alert('Item atualizado com sucesso!');
                
                // Limpar o formulário de atualização
                document.getElementById('update-item-form').reset();
                
            } catch (error) {
                console.error('Erro ao atualizar o item:', error);
                displayResult(`Erro ao atualizar o item: ${error.message}`);
                alert('Ocorreu um erro ao atualizar o item. Verifique o console para mais detalhes.');
            }
        });
    </script>
</body>
</html>