# Chase Bank Replica - Local Setup Guide

This is a complete offline Chase Bank demo application that runs entirely locally on Windows with XAMPP. No internet connection or external services are required.

## Features

- Complete offline operation with no internet required
- File-based authentication and local session management
- Local JSON file storage for accounts, transactions, and user data
- Exact Chase Bank UI replica with professional styling
- Account management with checking and savings accounts
- Money transfer between accounts
- Complete transaction history
- Responsive design for all screen sizes

## Prerequisites

You'll need XAMPP installed on your Windows machine. Download from: https://www.apachefriends.org/

## Installation Steps

### 1. Download and Install XAMPP

1. Download XAMPP from the link above
2. Run the installer and select default options
3. Choose to install Apache, MySQL (optional for this project), and PHP
4. Complete the installation

### 2. Copy Project Files

1. Navigate to your XAMPP installation folder (usually `C:\xampp`)
2. Open the `htdocs` folder
3. Copy all project files into the `htdocs` folder

Your folder structure should look like:
```
C:\xampp\htdocs\
├── index.php
├── dashboard.php
├── transfer.php
├── transactions.php
├── account.php
├── styles.css
├── api/
│   ├── login.php
│   ├── logout.php
│   ├── get_accounts.php
│   ├── get_transactions.php
│   └── transfer.php
└── data/
    ├── users.json
    ├── accounts.json
    └── transactions.json
```

### 3. Start XAMPP

1. Open XAMPP Control Panel (usually in Start Menu)
2. Click the "Start" button next to Apache
3. Wait for Apache to start (it will say "Running" in green)

### 4. Access the Application

1. Open your web browser (Chrome, Firefox, Edge, etc.)
2. Navigate to: `http://localhost/`
3. You should see the Chase login page

## Demo Accounts

Two demo accounts are pre-configured and ready to use:

**Account 1:**
- Email: `john@chase.demo`
- Password: `demo123`

**Account 2:**
- Email: `jane@chase.demo`
- Password: `demo123`

You can also see these credentials displayed on the login page.

## What You Can Do

### Login
- Sign in with either demo account
- Sessions are managed locally (no cloud services)

### View Accounts
- See all your checking and savings accounts
- View current balance for each account
- Click on any account for detailed information

### Transfer Money
- Transfer funds between your own accounts
- System validates available balance
- All transfers are recorded in transaction history

### View Transactions
- See complete transaction history
- Transactions show date, time, amount, and description
- View account-specific transaction activity

## Local Data Storage

All data is stored in JSON files in the `data/` folder:

- `users.json` - User credentials and account assignments
- `accounts.json` - Account details and balances
- `transactions.json` - Complete transaction history

Data persists between sessions as long as these files are not deleted.

## Resetting Data

To reset the application to its initial state:

1. Replace the files in the `data/` folder with fresh copies
2. All accounts will return to their original balances
3. All transactions will be reset

## Troubleshooting

### "Connection refused" or "page not found"
- Make sure Apache is running in XAMPP Control Panel
- Check you're accessing `http://localhost/` (not `https://`)

### Login not working
- Verify you're using the demo accounts listed above
- Check that the `data/users.json` file exists and is readable
- Make sure PHP is enabled in XAMPP

### Data not saving after transfers
- Verify the `data/` folder has write permissions
- Check that JSON files exist in the `data/` folder

### Page shows blank or gives errors
- Check XAMPP Control Panel - Apache should be green/Running
- View browser console (F12) for any errors
- Reload the page (Ctrl+R or Cmd+R)

## Stopping the Application

1. Open XAMPP Control Panel
2. Click "Stop" next to Apache
3. Apache will show as "Stopped"

The application can be restarted anytime by clicking "Start" again.

## File Descriptions

- `index.php` - Login page
- `dashboard.php` - Main account overview page
- `transfer.php` - Money transfer interface
- `transactions.php` - Full transaction history
- `account.php` - Individual account details
- `api/login.php` - Authentication handler
- `api/logout.php` - Session termination
- `api/get_accounts.php` - Fetch user accounts
- `api/get_transactions.php` - Fetch transaction history
- `api/transfer.php` - Process money transfers
- `styles.css` - All styling and responsive design
- `data/*.json` - Local data files (no database needed)

## Security Notes

This is a demo application for learning purposes. It runs completely offline and locally:
- No data is sent to any server
- No internet connection required
- All data stays on your local machine
- Passwords are simple demo credentials (not production-safe)

## Browser Compatibility

Works with all modern browsers:
- Google Chrome
- Mozilla Firefox
- Microsoft Edge
- Safari (on Windows via Parallels or other VM)

## System Requirements

- Windows 7 or later
- 500MB free disk space
- XAMPP installed and running
- Any modern web browser

---

Enjoy using your local Chase Bank demo!
