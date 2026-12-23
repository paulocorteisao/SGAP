const express = require('express');
const path = require('path');
const app = express();
const PORT = 3000;

// Permitir receber dados em JSON
app.use(express.json());
// Disponibilizar os ficheiros públicos
app.use(express.static(path.join(__dirname, 'public')));

// Rota inicial
app.get('/', (req, res) => {
    res.sendFile(
        path.join(__dirname, 'public', 'index.html')
    );
});
// Iniciar servidor
app.listen(PORT, () => {
    console.log(`SGAP iniciado em http://localhost:${PORT}`);
});