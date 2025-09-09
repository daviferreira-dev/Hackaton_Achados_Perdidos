// Atualizar item existente (PUT para substituir completo, PATCH para parcial)
async function atualizarItem(id, dadosAtualizados) {
    try {
        const response = await fetch(`https://hackaton.tecnologia.ws/api/items${id}`, {
            method: 'PATCH', // ou 'PATCH' para atualização parcial
            headers: {
                'Content-Type': 'application/json',
                // 'Authorization': 'Bearer seu-token-aqui'
            },
            body: JSON.stringify(dadosAtualizados)
        });

        if (!response.ok) {
            throw new Error(`Erro HTTP: ${response.status}`);
        }

        const itemAtualizado = await response.json();
        console.log('Item atualizado:', itemAtualizado);
        return itemAtualizado;
    } catch (error) {
        console.error('Erro ao atualizar item:', error);
        throw error;
    }
}

// Exemplo de uso
const dadosAtualizacao = {
    nome: 'Nome Atualizado',
    preco: 39.99
};

atualizarItem(123, dadosAtualizacao);