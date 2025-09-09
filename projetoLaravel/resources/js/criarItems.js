// Criar novo item
async function criarItem(novoItem) {
    try {
        const response = await fetch('https://hackaton.tecnologia.ws/api/items', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                // 'Authorization': 'Bearer seu-token-aqui'
            },
            body: JSON.stringify(novoItem)
        });

        if (!response.ok) {
            throw new Error(`Erro HTTP: ${response.status}`);
        }

        const itemCriado = await response.json();
        console.log('Item criado:', itemCriado);
        return itemCriado;
    } catch (error) {
        console.error('Erro ao criar item:', error);
        throw error;
    }
}

// Exemplo de uso
const novoItem = {
    nome: 'Novo Item',
    descricao: 'Descrição do novo item',
    preco: 29.99
};

criarItem(novoItem);