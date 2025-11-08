<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaction Receipt - #{{ str_pad($transaction->id, 4, '0', STR_PAD_LEFT) }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            background: white;
            color: #333;
            line-height: 1.6;
        }

        .receipt-container {
            max-width: 600px;
            margin: 20px auto;
            background: white;
            border: 2px solid #ddd;
            border-radius: 10px;
            overflow: hidden;
        }

        .receipt-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }

        .company-logo {
            font-size: 2rem;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .receipt-title {
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 5px;
        }

        .receipt-subtitle {
            opacity: 0.9;
            font-size: 1rem;
        }

        .receipt-body {
            padding: 30px;
        }

        .transaction-id {
            text-align: center;
            font-size: 2rem;
            font-weight: bold;
            color: #667eea;
            margin-bottom: 30px;
            padding: 15px;
            border: 2px dashed #667eea;
            border-radius: 10px;
        }

        .info-section {
            margin-bottom: 25px;
        }

        .section-title {
            font-size: 1.1rem;
            font-weight: bold;
            color: #333;
            margin-bottom: 15px;
            padding-bottom: 5px;
            border-bottom: 2px solid #f0f0f0;
        }

        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        .info-item {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #f5f5f5;
        }

        .info-label {
            font-weight: 600;
            color: #666;
        }

        .info-value {
            font-weight: bold;
            color: #333;
        }

        .amount-section {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            padding: 25px;
            border-radius: 10px;
            margin: 25px 0;
            text-align: center;
        }

        .amount-display {
            font-size: 3rem;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .amount-positive {
            color: #dc3545;
        }

        .amount-negative {
            color: #28a745;
        }

        .amount-label {
            font-size: 1.1rem;
            color: #666;
            margin-bottom: 20px;
        }

        .calculation {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
        }

        .calc-item {
            text-align: center;
        }

        .calc-amount {
            font-size: 1.2rem;
            font-weight: bold;
            color: #333;
        }

        .calc-label {
            font-size: 0.9rem;
            color: #666;
            margin-top: 5px;
        }

        .calc-operator {
            font-size: 1.5rem;
            font-weight: bold;
            color: #667eea;
        }

        .status-badge {
            display: inline-block;
            padding: 8px 20px;
            border-radius: 25px;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 0.9rem;
        }

        .status-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .status-pending {
            background: #fff3cd;
            color: #856404;
            border: 1px solid #ffeaa7;
        }

        .status-failed {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .receipt-footer {
            background: #f8f9fa;
            padding: 20px 30px;
            text-align: center;
            border-top: 1px solid #ddd;
        }

        .footer-text {
            color: #666;
            font-size: 0.9rem;
            margin-bottom: 10px;
        }

        .print-info {
            color: #999;
            font-size: 0.8rem;
        }

        @media print {
            body {
                margin: 0;
                background: white;
            }
            
            .receipt-container {
                margin: 0;
                border: none;
                border-radius: 0;
                box-shadow: none;
            }
            
            .no-print {
                display: none;
            }
        }

        @media (max-width: 600px) {
            .receipt-container {
                margin: 10px;
            }
            
            .info-grid {
                grid-template-columns: 1fr;
            }
            
            .calculation {
                flex-direction: column;
                gap: 10px;
            }
            
            .calc-operator {
                transform: rotate(90deg);
            }
        }

        .print-button {
            background: linear-gradient(45deg, #667eea, #764ba2);
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 25px;
            font-weight: bold;
            cursor: pointer;
            margin: 20px;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .print-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
    </style>
</head>
<body>
    <div class="receipt-container">
        <!-- Header -->
        <div class="receipt-header">
            <div class="company-logo">KraveMART</div>
            <div class="receipt-title">Transaction Receipt</div>
            <div class="receipt-subtitle">Payment Processing System</div>
        </div>

        <!-- Body -->
        <div class="receipt-body">
            <!-- Transaction ID -->
            <div class="transaction-id">
                #{{ str_pad($transaction->id, 4, '0', STR_PAD_LEFT) }}
            </div>

            <!-- Transaction Details -->
            <div class="info-section">
                <div class="section-title">Transaction Information</div>
                <div class="info-grid">
                    <div class="info-item">
                        <span class="info-label">Date:</span>
                        <span class="info-value">{{ $transaction->created_at->format('M d, Y') }}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Time:</span>
                        <span class="info-value">{{ $transaction->created_at->format('h:i A') }}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Reference:</span>
                        <span class="info-value">{{ $transaction->reference_id ?? 'N/A' }}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Status:</span>
                        <span class="info-value">
                            <span class="status-badge status-{{ $transaction->transaction_status }}">
                                {{ ucfirst($transaction->transaction_status) }}
                            </span>
                        </span>
                    </div>
                </div>
            </div>

            <!-- Rider Information -->
            <div class="info-section">
                <div class="section-title">Rider Information</div>
                <div class="info-grid">
                    <div class="info-item">
                        <span class="info-label">Rider ID:</span>
                        <span class="info-value">{{ $transaction->rider_id }}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Name:</span>
                        <span class="info-value">{{ $transaction->rider_name ?? 'N/A' }}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">City:</span>
                        <span class="info-value">{{ $transaction->city ?? 'N/A' }}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Company:</span>
                        <span class="info-value">KraveMART</span>
                    </div>
                </div>
            </div>

            <!-- Amount Section -->
            <div class="amount-section">
                @php
                    $amount = $transaction->deducted_amount;
                    $isNegative = $amount < 0;
                    $displayAmount = abs($amount);
                    $amountPrefix = $isNegative ? '+' : '-';
                    $amountClass = $isNegative ? 'amount-negative' : 'amount-positive';
                @endphp
                
                <div class="amount-display {{ $amountClass }}">
                    {{ $amountPrefix }}₨{{ number_format($displayAmount, 2) }}
                </div>
                
                <div class="amount-label">
                    @if($isNegative)
                        Credit Added to Rider Account
                    @else
                        Amount Deducted from Rider Account
                    @endif
                </div>

                <div class="calculation">
                    <div class="calc-item">
                        <div class="calc-amount">₨{{ number_format($transaction->current_amount ?? 0, 2) }}</div>
                        <div class="calc-label">Original Balance</div>
                    </div>
                    
                    <div class="calc-operator">
                        @if($isNegative) + @else - @endif
                    </div>
                    
                    <div class="calc-item">
                        <div class="calc-amount">₨{{ number_format($displayAmount, 2) }}</div>
                        <div class="calc-label">
                            @if($isNegative) Added @else Deducted @endif
                        </div>
                    </div>
                    
                    <div class="calc-operator">=</div>
                    
                    <div class="calc-item">
                        <div class="calc-amount">₨{{ number_format($transaction->remaining_amount ?? 0, 2) }}</div>
                        <div class="calc-label">Final Balance</div>
                    </div>
                </div>
            </div>

            <!-- Created By -->
            @if($transaction->user)
            <div class="info-section">
                <div class="section-title">Processing Information</div>
                <div class="info-grid">
                    <div class="info-item">
                        <span class="info-label">Processed By:</span>
                        <span class="info-value">{{ $transaction->user->name }}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">User Role:</span>
                        <span class="info-value">{{ ucfirst($transaction->user->role) }}</span>
                    </div>
                </div>
            </div>
            @endif
        </div>

        <!-- Footer -->
        <div class="receipt-footer">
            <div class="footer-text">
                Thank you for using KraveMART Payment System
            </div>
            <div class="print-info">
                Printed on {{ now()->format('M d, Y \a\t h:i A') }}
            </div>
        </div>
    </div>

    <!-- Print Button -->
    <div class="no-print" style="text-align: center;">
        <button class="print-button" onclick="window.print()">
            🖨️ Print Receipt
        </button>
        <button class="print-button" onclick="window.close()" style="background: #6c757d;">
            ✖️ Close
        </button>
    </div>

    <script>
        // Auto-print when page loads (optional)
        // window.onload = function() {
        //     window.print();
        // }
    </script>
</body>
</html>