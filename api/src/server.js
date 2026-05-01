const app = require('./app');
require('dotenv').config();

const PORT = process.env.PORT || 5000;

app.listen(PORT, () => {
  console.log(`
╔═══════════════════════════════════════════════╗
║   Electronic Online Shop API Server          ║
╠═══════════════════════════════════════════════╣
║   Port: ${PORT}                            ║
║   Environment: ${process.env.NODE_ENV || 'development'}               ║
║   Time: ${new Date().toLocaleString()}   ║
╚═══════════════════════════════════════════════╝
  `);
  console.log(`→ API available at http://localhost:${PORT}/api`);
  console.log(`→ Health check: http://localhost:${PORT}/api/health`);
});

module.exports = app;
