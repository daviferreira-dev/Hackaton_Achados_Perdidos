// Recuperar um item específico por ID
async function recuperarItem(id) {
    try {
        const response = await fetch(`https://hackaton.tecnologia.ws/api/items/${id}`, {
            method: 'GET',
            headers: {
                'Content-Type': 'application/json',
                // 'Authorization': 'Bearer seu-token-aqui'
            }
        });

        if (!response.ok) {
            throw new Error(`Erro HTTP: ${response.status}`);
        }

        const item = await response.json();
        console.log('Item recuperado:', item);
        return item;
    } catch (error) {
        console.error('Erro ao recuperar item:', error);
        throw error;
    }
}

// Usar
recuperarItem(123);