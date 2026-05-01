#!/usr/bin/env node

/**
 * Stripe API Key Setup Script
 * Interactive script to configure Stripe API keys
 */

const fs = require('fs');
const path = require('path');
const readline = require('readline');

const rl = readline.createInterface({
  input: process.stdin,
  output: process.stdout
});

const ENV_FILE = path.join(__dirname, '.env');
const BACKUP_FILE = path.join(__dirname, '.env.backup');

// Colors for console
const colors = {
  reset: '\x1b[0m',
  green: '\x1b[32m',
  red: '\x1b[31m',
  yellow: '\x1b[33m',
  blue: '\x1b[34m',
  cyan: '\x1b[36m',
  magenta: '\x1b[35m'
};

function log(color, message) {
  console.log(`${color}${message}${colors.reset}`);
}

function ask(question) {
  return new Promise((resolve) => {
    rl.question(question, (answer) => {
      resolve(answer.trim());
    });
  });
}

// Display header
function displayHeader() {
  console.log('\n');
  log(colors.cyan, '╔═══════════════════════════════════════════════════════════╗');
  log(colors.cyan, '║          🔑 Stripe API Key Configuration Tool            ║');
  log(colors.cyan, '╚═══════════════════════════════════════════════════════════╝');
  console.log('\n');
  log(colors.yellow, 'This script will help you configure your Stripe API keys.');
  log(colors.yellow, 'You can find your keys at: https://dashboard.stripe.com/apikeys');
  console.log('\n');
}

// Validate key formats
function validateSecretKey(key) {
  return key.startsWith('sk_test_') || key.startsWith('sk_live_');
}

function validatePublishableKey(key) {
  return key.startsWith('pk_test_') || key.startsWith('pk_live_');
}

function validateWebhookSecret(secret) {
  return secret === '' || secret.startsWith('whsec_');
}

function detectKeyType(key) {
  if (key.startsWith('sk_test_') || key.startsWith('pk_test_')) {
    return 'TEST';
  } else if (key.startsWith('sk_live_') || key.startsWith('pk_live_')) {
    return 'LIVE ⚠️';
  }
  return 'UNKNOWN';
}

// Read current .env file
function readEnvFile() {
  try {
    if (!fs.existsSync(ENV_FILE)) {
      log(colors.red, '❌ Error: .env file not found!');
      log(colors.red, `   Expected location: ${ENV_FILE}`);
      return null;
    }
    return fs.readFileSync(ENV_FILE, 'utf8');
  } catch (error) {
    log(colors.red, `❌ Error reading .env file: ${error.message}`);
    return null;
  }
}

// Backup current .env file
function backupEnvFile() {
  try {
    if (fs.existsSync(ENV_FILE)) {
      fs.copyFileSync(ENV_FILE, BACKUP_FILE);
      log(colors.green, '✓ Backup created: .env.backup');
      return true;
    }
    return false;
  } catch (error) {
    log(colors.red, `❌ Error creating backup: ${error.message}`);
    return false;
  }
}

// Update .env file with new keys
function updateEnvFile(envContent, updates) {
  try {
    let updatedContent = envContent;

    for (const [key, value] of Object.entries(updates)) {
      const regex = new RegExp(`^${key}=.*$`, 'm');
      if (updatedContent.match(regex)) {
        updatedContent = updatedContent.replace(regex, `${key}=${value}`);
      } else {
        // Add key if it doesn't exist
        updatedContent += `\n${key}=${value}`;
      }
    }

    fs.writeFileSync(ENV_FILE, updatedContent);
    log(colors.green, '✓ .env file updated successfully');
    return true;
  } catch (error) {
    log(colors.red, `❌ Error updating .env file: ${error.message}`);
    return false;
  }
}

// Test Stripe configuration
async function testStripeConfiguration(secretKey) {
  log(colors.yellow, '\nTesting Stripe configuration...');
  
  try {
    const Stripe = require('stripe');
    const stripe = new Stripe(secretKey);
    
    // Try to list payment intents (will work if key is valid)
    await stripe.paymentIntents.list({ limit: 1 });
    
    log(colors.green, '✅ Stripe API connection successful!');
    log(colors.green, '   Your API keys are valid and working.');
    return true;
  } catch (error) {
    if (error.message.includes('Invalid API Key')) {
      log(colors.red, '❌ Invalid API Key!');
      log(colors.red, '   Please check your Secret Key and try again.');
    } else if (error.message.includes('api_key')) {
      log(colors.red, '❌ API Key Error!');
      log(colors.red, '   Error:', error.message);
    } else {
      log(colors.yellow, '⚠️  Could not verify API key (network error or other issue)');
      log(colors.yellow, '   Error:', error.message);
    }
    return false;
  }
}

// Display current configuration
function displayCurrentConfig(envContent) {
  log(colors.cyan, '\n📋 Current Configuration:');
  console.log('─'.repeat(60));
  
  const lines = envContent.split('\n');
  const stripeLines = lines.filter(line => line.startsWith('STRIPE_'));
  
  stripeLines.forEach(line => {
    const [key, value] = line.split('=');
    if (value) {
      const masked = value.length > 20 ? value.substring(0, 15) + '...' : value;
      const isValid = !value.includes('your_') && value.length > 20;
      const status = isValid ? '✅' : '❌';
      log(colors.blue, `   ${status} ${key}: ${masked}`);
    }
  });
  console.log('─'.repeat(60));
}

// Main setup flow
async function runSetup() {
  displayHeader();

  // Read current configuration
  const envContent = readEnvFile();
  if (!envContent) {
    rl.close();
    process.exit(1);
  }

  displayCurrentConfig(envContent);

  console.log('\n');
  log(colors.cyan, '📝 Get your keys from: https://dashboard.stripe.com/apikeys');
  log(colors.yellow, '⚠️  Make sure Test Mode is enabled (unless you want Live mode)');
  console.log('\n');

  // Get Secret Key
  const secretKey = await ask(
    log(colors.magenta, '🔑 Enter your Stripe Secret Key (sk_test_... or sk_live_...):') + '\n> '
  );

  if (!validateSecretKey(secretKey)) {
    log(colors.red, '❌ Invalid Secret Key format!');
    log(colors.red, '   Must start with sk_test_ or sk_live_');
    rl.close();
    process.exit(1);
  }

  const keyType = detectKeyType(secretKey);
  log(colors.green, `✓ Valid Secret Key detected (${keyType} mode)`);
  console.log('\n');

  // Get Publishable Key
  const publishableKey = await ask(
    log(colors.magenta, '🔓 Enter your Stripe Publishable Key (pk_test_... or pk_live_...):') + '\n> '
  );

  if (!validatePublishableKey(publishableKey)) {
    log(colors.red, '❌ Invalid Publishable Key format!');
    log(colors.red, '   Must start with pk_test_ or pk_live_');
    rl.close();
    process.exit(1);
  }

  log(colors.green, '✓ Valid Publishable Key detected');
  console.log('\n');

  // Get Webhook Secret (optional)
  const webhookSecret = await ask(
    log(colors.magenta, '🔗 Enter your Stripe Webhook Secret (whsec_...) [Press Enter to skip]:') + '\n> '
  );

  if (webhookSecret && !validateWebhookSecret(webhookSecret)) {
    log(colors.red, '❌ Invalid Webhook Secret format!');
    log(colors.red, '   Must start with whsec_');
    rl.close();
    process.exit(1);
  }

  if (webhookSecret) {
    log(colors.green, '✓ Valid Webhook Secret detected');
  } else {
    log(colors.yellow, '⊘ Webhook Secret skipped (optional)');
  }

  console.log('\n');
  log(colors.cyan, '📋 Configuration Summary:');
  console.log('─'.repeat(60));
  log(colors.blue, `   Secret Key: ${secretKey.substring(0, 15)}... (${detectKeyType(secretKey)})`);
  log(colors.blue, `   Publishable Key: ${publishableKey.substring(0, 15)}... (${detectKeyType(publishableKey)})`);
  log(colors.blue, `   Webhook Secret: ${webhookSecret ? webhookSecret.substring(0, 15) + '...' : 'Not set'}`);
  console.log('─'.repeat(60));
  console.log('\n');

  // Confirm
  const confirm = await ask(
    log(colors.yellow, '⚠️  Do you want to save these keys to .env file? (yes/no):') + '\n> '
  );

  if (confirm.toLowerCase() !== 'yes' && confirm.toLowerCase() !== 'y') {
    log(colors.yellow, '❌ Configuration cancelled.');
    rl.close();
    process.exit(0);
  }

  // Backup current .env
  backupEnvFile();

  // Update .env file
  const updates = {
    'STRIPE_SECRET_KEY': secretKey,
    'STRIPE_PUBLISHABLE_KEY': publishableKey,
    'STRIPE_WEBHOOK_SECRET': webhookSecret || 'whsec_your_webhook_secret_here'
  };

  const success = updateEnvFile(envContent, updates);

  if (success) {
    console.log('\n');
    log(colors.green, '✅ Stripe keys configured successfully!');
    console.log('\n');

    // Test the configuration
    const testResult = await testStripeConfiguration(secretKey);

    console.log('\n');
    log(colors.cyan, '📋 Next Steps:');
    console.log('─'.repeat(60));
    log(colors.blue, '   1. Restart your API server:');
    log(colors.green, '      npm start');
    console.log('\n');
    log(colors.blue, '   2. Test with payment flow:');
    log(colors.green, '      node test-payment-flow.js');
    console.log('\n');
    log(colors.blue, '   3. Test with Stripe test card:');
    log(colors.green, '      Card: 4242 4242 4242 4242');
    log(colors.green, '      Expiry: 12/30');
    log(colors.green, '      CVC: 123');
    console.log('─'.repeat(60));
    console.log('\n');

    if (keyType.includes('LIVE')) {
      log(colors.red, '⚠️  WARNING: You are using LIVE keys!');
      log(colors.red, '   Real money will be processed.');
      log(colors.red, '   Use TEST keys for development.');
      console.log('\n');
    }
  } else {
    log(colors.red, '❌ Failed to update .env file');
  }

  rl.close();
}

// Run setup
runSetup().catch(error => {
  log(colors.red, '❌ Error during setup:');
  console.error(error);
  rl.close();
  process.exit(1);
});
