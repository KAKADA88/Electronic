const { v4: uuidv4 } = require('uuid');

const generateOrderNumber = () => {
  const timestamp = Date.now().toString(36);
  const uuid = uuidv4().replace(/-/g, '').substring(0, 8);
  return `ORD-${timestamp}-${uuid}`.toUpperCase();
};

const formatPrice = (price) => {
  return parseFloat(price).toFixed(2);
};

const paginate = (page, limit) => {
  const pageNum = parseInt(page) || 1;
  const limitNum = parseInt(limit) || 10;
  const offset = (pageNum - 1) * limitNum;
  return { page: pageNum, limit: limitNum, offset };
};

module.exports = { generateOrderNumber, formatPrice, paginate };
