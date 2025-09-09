async function getItems() {
    showLoading();
    
    try {
        const response = await fetch(`${API_URL}/items`, {
            method: 'GET',
            headers: getHeaders()
        });
        
        if (!response.ok) {
            throw new Error(`Erro HTTP: ${response.status}`);
        }
        
        const data = await response.json();
        displayResult(data, 'success');
    } catch (error) {
        handleError(error);
    }
}

getItems();