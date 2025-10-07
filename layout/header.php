<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Mahasiswa</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }

        /* Mini Sidebar Styles */
        .sidebar-collapsed {
            width: 80px !important;
        }

        @media (min-width: 1024px) {
            .sidebar-collapsed {
                width: 80px !important;
            }
        }

        .sidebar-collapsed .sidebar-text {
            opacity: 0;
            width: 0;
            overflow: hidden;
            margin-left: 0;
        }

        .sidebar-collapsed .sidebar-logo .sidebar-text {
            display: none;
        }

        .sidebar-collapsed nav a {
            justify-content: center;
            padding-left: 1.5rem;
            padding-right: 1.5rem;
            position: relative;
        }

        .sidebar-collapsed nav a i {
            margin-right: 0 !important;
        }

        .sidebar-collapsed .p-6 {
            padding-left: 1.5rem;
            padding-right: 1.5rem;
            justify-content: center;
        }

        .sidebar-collapsed .sidebar-logo {
            justify-content: center;
        }

        .sidebar-collapsed .logo-icon {
            margin-right: 0 !important;
        }

        /* Tooltip for collapsed sidebar */
        .sidebar-collapsed nav a:hover::after {
            content: attr(title);
            position: absolute;
            left: 100%;
            top: 50%;
            transform: translateY(-50%);
            background: #374151;
            color: white;
            padding: 0.5rem 0.75rem;
            border-radius: 0.375rem;
            font-size: 0.875rem;
            white-space: nowrap;
            z-index: 1000;
            margin-left: 0.5rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }

        /* Smooth transitions */
        .sidebar-text {
            transition: all 0.3s ease;
        }

        #sidebar {
            transition: width 0.3s ease;
        }

        nav a {
            transition: all 0.3s ease;
        }

        /* Toast Animation Styles */
        #toast-container {
            pointer-events: none;
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            max-width: 400px;
            width: 100%;
        }

        #toast-container > div {
            pointer-events: auto;
            margin-bottom: 12px;
        }

        /* Enhanced toast animations */
        @keyframes slideInRight {
            from {
                transform: translateX(100%) scale(0.95);
                opacity: 0;
            }
            to {
                transform: translateX(0) scale(1);
                opacity: 1;
            }
        }

        @keyframes slideOutRight {
            from {
                transform: translateX(0) scale(1);
                opacity: 1;
            }
            to {
                transform: translateX(100%) scale(0.95);
                opacity: 0;
            }
        }

        @keyframes bounceIn {
            0%, 20%, 40%, 60%, 80% {
                transform: translateY(-10px);
            }
            10%, 30%, 50%, 70%, 90% {
                transform: translateY(0);
            }
            100% {
                transform: translateY(0);
            }
        }

        /* Toast hover effects */
        #toast-container > div:hover {
            transform: scale(1.02);
            transition: transform 0.2s ease;
        }

        /* Progress bar for toast countdown */
        .toast-progress {
            position: absolute;
            bottom: 0;
            left: 0;
            height: 3px;
            background: currentColor;
            opacity: 0.3;
            transition: width linear;
        }

        /* Mobile responsive toast */
        @media (max-width: 640px) {
            #toast-container {
                top: 10px;
                right: 10px;
                left: 10px;
                max-width: none;
            }
        }

        /* Button Loading State */
        .btn-loading {
            position: relative;
            color: transparent !important;
        }

        .btn-loading::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 16px;
            height: 16px;
            margin: -8px 0 0 -8px;
            border: 2px solid #ffffff;
            border-radius: 50%;
            border-right-color: transparent;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        /* Smooth state transitions */
        .delete-btn {
            transition: all 0.2s ease-in-out;
        }

        .delete-btn:disabled {
            opacity: 0.7;
            cursor: not-allowed;
        }

        /* Improved focus states */
        .delete-btn:focus {
            outline: 2px solid #ef4444;
            outline-offset: 2px;
        }

        /* Hover effects that remain consistent */
        .delete-btn:not(:disabled):hover {
            background-color: #dc2626;
            transform: translateY(-1px);
            box-shadow: 0 4px 8px rgba(239, 68, 68, 0.3);
        }

        /* General button hover effects */
        .btn-hover {
            transition: all 0.2s ease-in-out;
        }
        
        .btn-hover:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        /* Table row hover */
        .table-row:hover {
            background-color: #f8fafc;
            transition: background-color 0.2s ease-in-out;
        }

        /* Fade in animation */
        .fade-in {
            animation: fadeIn 0.3s ease-in-out;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>

<body class="bg-gray-100">
    <div class="flex h-screen">