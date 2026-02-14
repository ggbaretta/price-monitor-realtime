import './bootstrap';

Echo.channel('price-monitor')
    .listen('PriceUpdated', (e) => {
        console.log('Preço atualizado:', e.product, e.price);
        document.getElementById('price-display').innerText = `R$ ${e.price}`;
    });