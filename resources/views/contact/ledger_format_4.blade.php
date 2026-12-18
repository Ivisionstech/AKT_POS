@php
    $raw_rows = (isset($ledger_details['ledger']) && is_array($ledger_details['ledger']))
                ? $ledger_details['ledger']
                : [];

    $opening       = (float) ($ledger_details['beginning_balance'] ?? 0);
    $totalPaid     = (float) ($ledger_details['total_paid']        ?? 0);
    $totalInvoice  = (float) ($ledger_details['total_invoice']     ?? 0);
    $totalPurchase = (float) ($ledger_details['total_purchase']    ?? 0);
    $balanceDueRaw = (float) ($ledger_details['balance_due']       ?? 0);

    $toFloat = function ($val) {
        if ($val === null || $val === '') return 0.0;
        if (is_numeric($val)) return (float) $val;
        $clean = str_replace([',', ' ', 'Rs', 'PKR', '₨', 'â'], '', (string) $val);
        return is_numeric($clean) ? (float) $clean : 0.0;
    };

    $rows = [];
    $running = 0;
    $totalDebit = 0;
    $totalCredit = 0;

    foreach ($raw_rows as $index => $r) {
        $debit  = $toFloat($r['debit']  ?? 0);
        $credit = $toFloat($r['credit'] ?? 0);
        $type   = (string) ($r['type'] ?? '');
        $final  = $toFloat($r['final_total'] ?? ($r['total'] ?? 0));

        // Payment rows where debit/credit are empty — use final_total
        if (stripos($type, 'payment') !== false) {
            if ($credit == 0 && $debit == 0 && $final > 0) {
                $credit = $final;
            } elseif ($final < 0) {
                $debit = abs($final);
            }
        }

        // Return rows
        if (stripos($type, 'return') !== false && $debit == 0 && $credit == 0 && $final > 0) {
            $debit = $final;
        }

        // Opening Balance row handling
        if (stripos($type, 'opening') !== false) {
            if ($debit == 0 && $credit == 0 && $opening != 0) {
                if ($opening < 0) {
                    $credit = abs($opening);
                } else {
                    $debit = $opening;
                }
            }
        }

        if ($debit == 0 && $credit == 0 && $final == 0) {
            continue;
        }

        $totalDebit  += $debit;
        $totalCredit += $credit;

        // Running balance: Debit increases (+DR), Credit decreases (-CR)
        $running += ($debit - $credit);

        $r['calc_balance'] = $running;
        $r['bal_tag']      = $running > 0 ? 'DR' : 'CR';
        $r['bal_abs']      = abs($running);
        $r['debit_num']    = $debit;
        $r['credit_num']   = $credit;

        $rows[] = $r;
    }

    $closingBalance      = $running;
    $balanceDue          = ($closingBalance != 0) ? $closingBalance : $balanceDueRaw;
    $balanceTag          = ($closingBalance >= 0) ? 'DR' : 'CR';
    $totalDisplayBalance = abs($closingBalance);
    $totalDisplayTag     = $balanceTag;

    $contactName = trim(($contact->name ?? '') . ' ' . ($contact->supplier_business_name ?? ''));
    if ($contactName === '') { $contactName = 'N/A'; }

    $mobile = $contact->mobile ?? '—';
    if ($mobile === '' || $mobile === null) { $mobile = '—'; }

    $sDate = $ledger_details['start_date'] ?? ($start_date ?? '');
    $eDate = $ledger_details['end_date']   ?? ($end_date   ?? '');

    $logoCandidates = [
        'img/logoAKT.PNG',
        'img/logoAKT.png',
        'img/Su-logo.jpeg',
        'img/Su-logo.jpg',
    ];
    $logoPath = 'img/logoAKT.PNG';
    foreach ($logoCandidates as $candidate) {
        if (file_exists(public_path($candidate))) {
            $logoPath = $candidate;
            break;
        }
    }
    $logo = asset($logoPath);

    $bizName = $contact->business->name ?? 'AKT Sanitary';
    $bizAddrRaw = $contact->business->business_address ?? 'Kangniwala bypass Pipliwala Chowk, Gujranwala, Pakistan';
    $bizAddr = trim(strip_tags($bizAddrRaw));
@endphp

<style>
    .f4-container {
        font-family: 'Segoe UI', Roboto, sans-serif;
        max-width: 1320px;
        margin: 20px auto;
        color: #0f2a4d;
    }

    .f4-wrap {
        background: #ffffff;
        border: 1px solid #c7d9f0;
        border-radius: 18px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(15, 45, 95, .10);
    }

    /* Header */
    .f4-head {
        display: flex;
        align-items: center;
        gap: 16px;
        padding: 22px 26px;
        background: linear-gradient(135deg, #1e3a6e 0%, #2b5f9e 100%);
        color: #ffffff;
    }
    .f4-head img {
        width: 72px;
        height: 72px;
        max-width: 72px;
        max-height: 72px;
        border-radius: 14px;
        object-fit: contain;
        border: 2px solid #ffffff;
        background: #fff;
        padding: 4px;
    }
    .f4-head h2 { margin: 0; font-size: 23px; font-weight: 700; color: #fff; }
    .f4-head .company { font-size: 13px; color: #cfe0f5; margin-top: 2px; }
    .f4-head .date-range { font-size: 12.5px; color: #cfe0f5; margin-top: 6px; }
    .f4-head .date-range span {
        background: rgba(255,255,255,.18);
        padding: 3px 12px;
        border-radius: 20px;
        font-weight: 600;
    }

    /* Table */
    .f4-body { padding: 0 26px 12px; overflow-x: auto; }
    .f4-table { width: 100%; border-collapse: collapse; font-size: 13.5px; }
    .f4-table thead tr { background: #dce8f7; color: #0f2a4d; }
    .f4-table th {
        padding: 12px 10px;
        text-align: left;
        font-weight: 600;
        white-space: nowrap;
    }
    .f4-table th:nth-child(n+6),
    .f4-table td:nth-child(n+6) { text-align: right; }
    .f4-table tbody tr { border-bottom: 1px solid #edf3fb; }
    .f4-table tbody tr:nth-child(even) { background: #f8fbff; }
    .f4-table tbody tr:hover { background: #eef5fd; }
    .f4-table td { padding: 11px 10px; color: #1a3a63; vertical-align: middle; }

    .f4-table .debit  { color: #1d4ed8; font-weight: 600; white-space: nowrap; }
    .f4-table .credit { color: #b45309; font-weight: 600; white-space: nowrap; }
    .f4-table .bal    { color: #0f2a4d; font-weight: 700; white-space: nowrap; }
    .f4-table .dr     { color: #1d4ed8; font-weight: 700; }
    .f4-table .cr     { color: #16a34a; font-weight: 700; }

    .f4-table tfoot tr {
        background: #1e3a6e;
        color: #ffffff;
        font-weight: 700;
    }
    .f4-table tfoot td {
        padding: 13px 10px;
        text-align: right;
        color: #fff;
        font-size: 14px;
        white-space: nowrap;
    }
    .f4-table tfoot td:first-child { text-align: right; }

    /* Footer */
    .f4-foot {
        padding: 14px 26px;
        background: #eef4fb;
        border-top: 1px solid #d4e3f5;
        font-size: 12px;
        color: #3d5c82;
        display: flex; justify-content: space-between; flex-wrap: wrap; gap: 6px;
    }

    /* ── PDF / mPDF overrides ── */
    @if(!empty($for_pdf))
        body {
            background: #fff !important;
            padding: 10px !important;
        }
        .f4-container {
            max-width: 100% !important;
            width: 100% !important;
            margin: 0 !important;
        }
        .f4-wrap {
            border-radius: 0 !important;
            box-shadow: none !important;
        }
        .f4-head {
            display: table !important;
            width: 100% !important;
            padding: 12px 14px !important;
            box-sizing: border-box;
        }
        .f4-head .logo-col {
            display: table-cell !important;
            vertical-align: middle !important;
            width: 80px !important;
            text-align: center !important;
        }
        .f4-head .text-col {
            display: table-cell !important;
            vertical-align: middle !important;
            padding-left: 12px !important;
        }
        .f4-head img {
            width: 62px !important;
            height: 62px !important;
            max-width: 62px !important;
            max-height: 62px !important;
            border-radius: 8px !important;
        }
        .f4-head h2 { font-size: 18px !important; }
        .f4-head .company { font-size: 10px !important; }
        .f4-head .date-range { font-size: 10px !important; }

        .f4-body { padding: 0 14px 10px !important; }
        .f4-table { font-size: 9.5px !important; }
        .f4-table th, .f4-table td {
            padding: 6px 5px !important;
            word-wrap: break-word !important;
        }
        .f4-table tfoot td { font-size: 10px !important; padding: 8px 5px !important; }

        .f4-foot {
            padding: 8px 14px !important;
            font-size: 9px !important;
        }
    @endif

    @media print {
        .no-print { display: none !important; }
        .f4-container { max-width: 100%; margin: 0; }
        .f4-wrap { box-shadow: none; border: none; }
    }
</style>

<div class="f4-container">
    <div class="f4-wrap">

        {{-- HEADER --}}
        @if(!empty($for_pdf))
            <div class="f4-head">
                <div class="logo-col">
                    <img src="{{ $logo }}" alt="Logo">
                </div>
                <div class="text-col">
                    <h2>Account Ledger</h2>
                    <div class="company">{{ $bizName }} — {{ $bizAddr }}</div>
                    <div class="date-range">{{ $sDate }} — {{ $eDate }}</div>
                </div>
            </div>
        @else
            <div class="f4-head">
                <img src="{{ $logo }}" alt="Logo" onerror="this.style.display='none'">
                <div>
                    <h2>Account Ledger</h2>
                    <div class="company">{{ $bizName }} — {{ $bizAddr }}</div>
                    <div class="date-range">
                        <span>{{ $sDate }} — {{ $eDate }}</span>
                    </div>
                </div>
            </div>
        @endif

        {{-- PARTY + SUMMARY (COMMENTED OUT — KEPT FOR FUTURE USE) --}}
        {{--
        <div class="f4-info-row">
            <div class="f4-party">
                <div class="lbl">Party</div>
                <div class="name">{{ $contactName }}</div>
                <div class="meta">
                    Mobile: {{ $mobile }}<br>
                    {{ $contact->city ?? '' }}@if(!empty($contact->state)), {{ $contact->state }}@endif
                    @if(!empty($contact->country)), {{ $contact->country }}@endif
                </div>
            </div>

            <div class="f4-summary">
                <div class="s-row">
                    <span class="l">Opening Balance</span>
                    <span class="v">{{ number_format($opening, 2) }}</span>
                </div>
                @if(($contact->type ?? '') == 'supplier' || ($contact->type ?? '') == 'both')
                    <div class="s-row">
                        <span class="l">Total Purchase</span>
                        <span class="v">{{ number_format($totalPurchase, 2) }}</span>
                    </div>
                @endif
                @if(($contact->type ?? '') == 'customer' || ($contact->type ?? '') == 'both')
                    <div class="s-row">
                        <span class="l">Total Invoice</span>
                        <span class="v">{{ number_format($totalInvoice, 2) }}</span>
                    </div>
                @endif
                <div class="s-row">
                    <span class="l">Total Paid</span>
                    <span class="v">{{ number_format($totalPaid, 2) }}</span>
                </div>
                <div class="s-row due">
                    <span class="l">Balance Due</span>
                    <span class="v">{{ number_format(abs($balanceDue), 2) }} {{ $balanceTag }}</span>
                </div>
            </div>
        </div>
        --}}

        {{-- STATEMENT TABLE (ALL ENTRIES — ACTIVE) --}}
        <div class="f4-body">
            <table class="f4-table">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Ref No</th>
                        <th>Type</th>
                        <th>Location</th>
                        <th>Payment Status</th>
                        <th>Debit</th>
                        <th>Credit</th>
                        <th>Balance</th>
                        <th>Payment Method</th>
                        <th>Others</th>
                    </tr>
                </thead>
                <tbody>
                    @if(count($rows) > 0)
                        @foreach($rows as $row)
                            <tr>
                                <td>{{ $row['date'] ?? '—' }}</td>
                                <td>{{ $row['ref_no'] ?? '—' }}</td>
                                <td>{{ $row['type'] ?? '—' }}</td>
                                <td>{{ $row['location'] ?? '—' }}</td>
                                <td>{{ $row['payment_status'] ?? '—' }}</td>
                                <td class="debit">
                                    {{ $row['debit_num'] > 0 ? number_format($row['debit_num'], 2) : '' }}
                                </td>
                                <td class="credit">
                                    {{ $row['credit_num'] > 0 ? number_format($row['credit_num'], 2) : '' }}
                                </td>
                                <td class="bal">
                                    {{ number_format($row['bal_abs'], 2) }}
                                    <span class="{{ $row['bal_tag'] == 'DR' ? 'dr' : 'cr' }}">{{ $row['bal_tag'] }}</span>
                                </td>
                                <td>{{ $row['payment_method'] ?? '—' }}</td>
                                <td>{!! $row['others'] ?? '—' !!}</td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="10" style="padding:22px;text-align:center;color:#6b8ab5;">
                                No ledger entries found for this period.
                            </td>
                        </tr>
                    @endif
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="5">Total</td>
                        <td>{{ number_format($totalDebit, 2) }}</td>
                        <td>{{ number_format($totalCredit, 2) }}</td>
                        <td style="white-space: nowrap;">
                            {{ number_format($totalDisplayBalance, 2) }}
                            <span>{{ $totalDisplayTag }}</span>
                        </td>
                        <td></td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </div>

        {{-- FOOTER --}}
        <div class="f4-foot">
            <span>Generated on {{ date('d M Y, h:i A') }}</span>
            <span>{{ $bizName }} • Account Ledger (Format 4)</span>
        </div>
    </div>
</div>