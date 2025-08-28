// middleware/index.js
const express = require('express');
const app = express();
app.use(express.json());

app.get('/webhook', (req, res) => {
  res.status(200).send('OK');
});


app.post('/webhook', (req, res) => {
  const pedido = req.body;
  console.log("📦 Pedido recibido desde WooCommerce:");
  console.dir(pedido, { depth: null });

  // Aquí vas a transformar el pedido y enviarlo a SoftRestaurant en la próxima etapa

  res.status(200).json({ message: 'Pedido recibido correctamente' });
});

app.listen(5000, () => {
  console.log("🚀 Middleware escuchando en http://localhost:5000");
});

