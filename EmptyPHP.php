      <!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01//EN" "http://www.w3.org/TR/html4/strict.dtd">
        <html>
            <head>
                <META HTTP-EQUIV="Content-Type" CONTENT="text/html; charset=UTF-8">
<link rel="stylesheet" type="text/css" href="yui/grids/grids.css">
<link rel="stylesheet" type="text/css" href="yui/fonts/fonts.css">
<link rel="stylesheet" type="text/css" href="yui/menu/assets/skins/sam/menu.css">
<script type="text/javascript" src="yui/yahoo-dom-event/yahoo-dom-event.js"></script>
<script type="text/javascript" src="yui/container/container.js"></script>
<script type="text/javascript" src="yui/menu/menu.js"></script>

<link rel="stylesheet" type="text/css" href="yui/treeview/assets/skins/sam/treeview.css"/>
<script type="text/javascript" src="yui/treeview/treeview.js"></script>
  <script type="text/javascript">
        var tree1;
        (function()
        {
            var treeInit = function()
            {
		tree1 = new YAHOO.widget.TreeView("markup");
		tree1.render();
		tree1.subscribe('dblClickEvent',tree1.onEventEditNode);
            }
            YAHOO.util.Event.onDOMReady(treeInit);
        })();


    </script>              <title> - Sub Account Entry</title>
              <link rel="stylesheet" type="text/css" href="./themes/greyish/css/style.css">
                <link rel="shortcut icon" href="./themes/greyish/images/favicon.ico">
                <script type="text/javascript">
                    YAHOO.util.Event.onContentReady("application_menu", function ()
                    {
                        var oMenuBar = new YAHOO.widget.MenuBar("application_menu", {autosubmenudisplay:true});
                        oMenuBar.render();
                    })
                </script>
            </head>

            <body class="yui-skin-sam"> <!-- body pake class yui -->
                <div id="doc3"> <!-- #doc = 750px; #doc2 = 950px; #doc3 = 100%; #doc4 = 974px -->
                    <div id="hd"> <!-- header taro disini -->
                        <div id="biglogo"></div> <!-- logo -->
                    </div>
                    <div id="bd"> <!-- isi halaman taroh disini -->

                        <div id="content"> <!-- isi halaman -->
                              <div id="application_menu" class="yuimenubar yuimenubarnav"> <!-- nama menu -->
                                    <div class="bd">
                                        <ul class="first-of-type">
                                            <li class="yuimenubaritem first-of-type"><a class="yuimenubaritemlabel" href="#do">User</a>
                                                <div id="do" class="yuimenu">
                                                    <div class="bd">

                                                        <ul>
                                                            <li class="yuimenuitem"><a class="yuimenuitemlabel" href="?do=logout">Log Out</a></li>
                                                            <li class="yuimenuitem"><a class="yuimenuitemlabel" href="?do=changepass">Change Password</a></li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </li>
                                <li class="yuimenubaritem first-of-type"><a class="yuimenubaritemlabel" href="#Setup">Setup</a>

                                    <div id="Setup" class="yuimenu">
                                        <div class="bd">
                                            <ul>
                                                <li class="yuimenuitem"><a href="/susiair/index.php?page=48">Reset Accounting</a></li>
                                                <li class="yuimenuitem"><a href="/susiair/index.php?page=39">Accounting Information</a></li>
                                                <li class="yuimenuitem"><a href="/susiair/index.php?page=77">Accounting Period</a></li>
                                                <li class="yuimenuitem"><a href="/susiair/index.php?page=37">Book Code</a></li>
                                                <li class="yuimenuitem"><a class="yuimenuitemlabel" href="#">Balances</a>

                                                    <div id="BalancesSetup" class="yuimenu">
                                                        <div class="bd">
                                                            <ul class="first-of-type">
                                                                <li class="yuimenuitem"><a class="yuimenuitemlabel" href="/susiair/index.php?page=36">Account Opening Balance</a></li>
                                                                <li class="yuimenuitem"><a class="yuimenuitemlabel" href="/susiair/index.php?page=54">Vendor Balance</a></li>
                                                                <li class="yuimenuitem"><a class="yuimenuitemlabel" href="/susiair/index.php?page=55">Customer Balance</a></li>
                                                            </ul>

                                                        </div>
                                                    </div>
                                                </li>
                                                <li class="yuimenuitem"><a class="yuimenuitemlabel" href="#">COA</a>
                                                    <div id="COASetup" class="yuimenu">
                                                        <div class="bd">
                                                            <ul class="first-of-type">
                                                                <li class="yuimenuitem"><a class="yuimenuitemlabel" href="/susiair/index.php?page=33">COA</a></li>

                                                                <li class="yuimenuitem"><a class="yuimenuitemlabel" href="/susiair/index.php?page=59">Import COA</a></li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </li>
                                                <li class="yuimenuitem"><a href="/susiair/index.php?page=34">Currency</a></li>
                                                <li class="yuimenuitem"><a href="/susiair/index.php?page=35">General Journal Template</a></li>
                                                <li class="yuimenuitem"><a href="/susiair/index.php?page=38">Link Account</a></li>
                                                <li class="yuimenuitem"><a class="yuimenuitemlabel" href="#">Sub Account</a>

                                                    <div id="Sub AccountSetup" class="yuimenu">
                                                        <div class="bd">
                                                            <ul class="first-of-type">
                                                                <li class="yuimenuitem"><a class="yuimenuitemlabel" href="/susiair/index.php?page=53">Aircraft</a></li>
                                                                <li class="yuimenuitem"><a class="yuimenuitemlabel" href="/susiair/index.php?page=5">Bank</a></li>
                                                                <li class="yuimenuitem"><a class="yuimenuitemlabel" href="/susiair/index.php?page=6">Cash</a></li>
                                                                <li class="yuimenuitem"><a class="yuimenuitemlabel" href="/susiair/index.php?page=3">Customer</a></li>

                                                                <li class="yuimenuitem"><a class="yuimenuitemlabel" href="/susiair/index.php?page=9">Employee</a></li>
                                                                <li class="yuimenuitem"><a class="yuimenuitemlabel" href="/susiair/index.php?page=64">Flight Route</a></li>
                                                                <li class="yuimenuitem"><a class="yuimenuitemlabel" href="/susiair/index.php?page=2">Vendor</a></li>
                                                                <li class="yuimenuitem"><a class="yuimenuitemlabel" href="/susiair/index.php?page=42">Other Sub Account</a></li>
                                                            </ul>
                                                        </div>
                                                    </div>

                                                </li>
                                                <li class="yuimenuitem"><a href="/susiair/index.php?page=40">Transaction Code</a></li>
                                                <li class="yuimenuitem"><a href="/susiair/index.php?page=78">Segment Entry</a></li>
                                                <li class="yuimenuitem"><a href="/susiair/index.php?page=79">Sub Account Entry</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                </li>
                                <li class="yuimenubaritem first-of-type"><a class="yuimenubaritemlabel" href="#Accounting">Accounting</a>

                                    <div id="Accounting" class="yuimenu">
                                        <div class="bd">
                                            <ul>
                                                <li class="yuimenuitem"><a class="yuimenuitemlabel" href="#">Purchases</a>
                                                    <div id="PurchasesAccounting" class="yuimenu">
                                                        <div class="bd">
                                                            <ul class="first-of-type">
                                                                <li class="yuimenuitem"><a class="yuimenuitemlabel" href="/susiair/index.php?page=56">Purchase Invoice from DO</a></li>

                                                                <li class="yuimenuitem"><a class="yuimenuitemlabel" href="/susiair/index.php?page=13">Purchases Invoice</a></li>
                                                                <li class="yuimenuitem"><a class="yuimenuitemlabel" href="/susiair/index.php?page=14">Purchases Invoice Approval</a></li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </li>
                                                <li class="yuimenuitem"><a class="yuimenuitemlabel" href="#">Sales</a>

                                                    <div id="SalesAccounting" class="yuimenu">
                                                        <div class="bd">
                                                            <ul class="first-of-type">
                                                                <li class="yuimenuitem"><a class="yuimenuitemlabel" href="/susiair/index.php?page=15">Sales Invoice</a></li>
                                                                <li class="yuimenuitem"><a class="yuimenuitemlabel" href="/susiair/index.php?page=16">Sales Invoice Approval</a></li>
                                                                <li class="yuimenuitem"><a class="yuimenuitemlabel" href="/susiair/index.php?page=47">Sales Invoice Edit</a></li>
                                                            </ul>

                                                        </div>
                                                    </div>
                                                </li>
                                                <li class="yuimenuitem"><a class="yuimenuitemlabel" href="#">General Journal</a>
                                                    <div id="General JournalAccounting" class="yuimenu">
                                                        <div class="bd">
                                                            <ul class="first-of-type">
                                                                <li class="yuimenuitem"><a class="yuimenuitemlabel" href="/susiair/index.php?page=17">General Journal Entry</a></li>

                                                                <li class="yuimenuitem"><a class="yuimenuitemlabel" href="/susiair/index.php?page=43">General Journal Edit</a></li>
                                                                <li class="yuimenuitem"><a class="yuimenuitemlabel" href="/susiair/index.php?page=58">Import General Journal</a></li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </li>
                                                <li class="yuimenuitem"><a class="yuimenuitemlabel" href="#">Transaction Posting</a>

                                                    <div id="Transaction PostingAccounting" class="yuimenu">
                                                        <div class="bd">
                                                            <ul class="first-of-type">
                                                                <li class="yuimenuitem"><a class="yuimenuitemlabel" href="/susiair/index.php?page=18">Posting</a></li>
                                                                <li class="yuimenuitem"><a class="yuimenuitemlabel" href="/susiair/index.php?page=49">Unposting</a></li>
                                                            </ul>
                                                        </div>
                                                    </div>

                                                </li>
                                                <li class="yuimenuitem"><a href="/susiair/index.php?page=19">Closing Entry</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                </li>
                                <li class="yuimenubaritem first-of-type"><a class="yuimenubaritemlabel" href="#Treasury">Treasury</a>
                                    <div id="Treasury" class="yuimenu">

                                        <div class="bd">
                                            <ul>
                                                <li class="yuimenuitem"><a href="/susiair/index.php?page=20">Purchases Payment</a></li>
                                                <li class="yuimenuitem"><a href="/susiair/index.php?page=21">Receive Payment</a></li>
                                            </ul>
                                            <ul>
                                                <li class="yuimenuitem"><a class="yuimenuitemlabel" href="#">Direct Payment</a>
                                                    <div id="Direct PaymentTreasury" class="yuimenu">

                                                        <div class="bd">
                                                            <ul class="first-of-type">
                                                                <li class="yuimenuitem"><a class="yuimenuitemlabel" href="/susiair/index.php?page=44">Bank</a></li>
                                                                <li class="yuimenuitem"><a class="yuimenuitemlabel" href="/susiair/index.php?page=22">Cash</a></li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </li>

                                                <li class="yuimenuitem"><a class="yuimenuitemlabel" href="#">Direct Receive</a>
                                                    <div id="Direct ReceiveTreasury" class="yuimenu">
                                                        <div class="bd">
                                                            <ul class="first-of-type">
                                                                <li class="yuimenuitem"><a class="yuimenuitemlabel" href="/susiair/index.php?page=45">Bank</a></li>
                                                                <li class="yuimenuitem"><a class="yuimenuitemlabel" href="/susiair/index.php?page=23">Cash</a></li>
                                                            </ul>

                                                        </div>
                                                    </div>
                                                </li>
                                            </ul>
                                            <ul>
                                                <li class="yuimenuitem"><a href="/susiair/index.php?page=24">Bank Reconciliation</a></li>
                                            </ul>
                                        </div>
                                    </div>

                                </li>
                                <li class="yuimenubaritem first-of-type"><a class="yuimenubaritemlabel" href="#Report">Report</a>
                                    <div id="Report" class="yuimenu">
                                        <div class="bd">
                                            <ul>
                                                <li class="yuimenuitem"><a class="yuimenuitemlabel" href="#">Purchases</a>
                                                    <div id="PurchasesReport" class="yuimenu">
                                                        <div class="bd">

                                                            <ul class="first-of-type">
                                                                <li class="yuimenuitem"><a class="yuimenuitemlabel" href="/susiair/index.php?page=25">Outstanding Payable</a></li>
                                                                <li class="yuimenuitem"><a class="yuimenuitemlabel" href="/susiair/index.php?page=26">Aging Payable</a></li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </li>
                                                <li class="yuimenuitem"><a class="yuimenuitemlabel" href="#">Sales</a>

                                                    <div id="SalesReport" class="yuimenu">
                                                        <div class="bd">
                                                            <ul class="first-of-type">
                                                                <li class="yuimenuitem"><a class="yuimenuitemlabel" href="/susiair/index.php?page=27">Outstanding Receivable</a></li>
                                                                <li class="yuimenuitem"><a class="yuimenuitemlabel" href="/susiair/index.php?page=28">Aging Receivable</a></li>
                                                            </ul>
                                                        </div>
                                                    </div>

                                                </li>
                                                <li class="yuimenuitem"><a href="/susiair/index.php?page=29">Transaction List</a></li>
                                                <li class="yuimenuitem"><a href="/susiair/index.php?page=30">Bank Reconciliation</a></li>
                                                <li class="yuimenuitem"><a href="/susiair/index.php?page=31">General Ledger</a></li>
                                                <li class="yuimenuitem"><a href="/susiair/index.php?page=32">Trial Balance</a></li>
                                                <li class="yuimenuitem"><a href="/susiair/index.php?page=62">Balance Sheet</a></li>
                                                <li class="yuimenuitem"><a href="/susiair/index.php?page=65">Income Statement</a></li>
                                            </ul>
                                        </div>

                                    </div>
                                </li>
                                <li class="yuimenubaritem first-of-type"><a class="yuimenubaritemlabel" href="#Utilities">Utilities</a>
                                    <div id="Utilities" class="yuimenu">
                                        <div class="bd">
                                            <ul>
                                                <li class="yuimenuitem"><a href="/susiair/index.php?page=50">Aircraft Tracker Entry</a></li>
                                                <li class="yuimenuitem"><a href="/susiair/index.php?page=72">Aircraft Tracker Edit</a></li>
                                                <li class="yuimenuitem"><a href="/susiair/index.php?page=71">Aircraft Tracker Import</a></li>
                                                <li class="yuimenuitem"><a href="/susiair/index.php?page=52">Aircraft Tracker Report</a></li>
                                            </ul>

                                        </div>
                                    </div>
                                </li>
                                      </ul>
                                    </div>
                                </div>
                                  <h1>Sub Account Entry</h1>
  <div id="tree_coa">

        <ul>
                  <li class="expanded"><b>1 - Asset</b>
                        <ul>
                  <li class="expanded"><b>11 - Cash and cash equivalent</b>
                        <ul>
                  <li class="expanded"><b>111 - Cash</b>
                        <ul>

                  <li>1111 - Cash - Rupiah</li>
                  <li>1112 - Cash - USD</li>
                          </ul>
                        </li>
                  <li class="expanded"><b>112 - Bank</b>
                        <ul>
                  <li>1121 - Bank Rupiah</li>

                  <li>1122 - Bank USD</li>
                  <li>1130 - Deposit</li>
                          </ul>
                        </li>
                  <li class="expanded"><b>119 - Clearing</b>
                        <ul>
                  <li>1199 - Cash Clearing Account</li>

                          </ul>
                        </li>
                  <li class="expanded"><b>12 - Receivables</b>
                        <ul>
                  <li class="expanded"><b>121 - Receivable - Customers</b>
                        <ul>
                  <li>1211 - Account Receivable - Rupiah</li>

                  <li>1212 - Account Receivable - US$</li>
                          </ul>
                        </li>
                  <li class="expanded"><b>122 - Receivable – Employee</b>
                        <ul>
                  <li>1221 - Loan to Employee</li>
                  <li>1222 - Cash Bond</li>

                          </ul>
                        </li>
                  <li class="expanded"><b>123 - Receivable - Affiliate</b>
                        <ul>
                  <li>1231 - Account Receivable - Affiliate</li>
                          </ul>
                        </li>
                  <li class="expanded"><b>124 - Receivable - Others</b>

                        <ul>
                  <li>1241 - Account Receivable - Others</li>
                          </ul>
                        </li>
                  <li class="expanded"><b>13 - Inventories</b>
                        <ul>
                  <li>1311 - Inventory - Avtur</li>

                  <li>1312 - Inventory - Fuel</li>
                  <li>1313 - Inventory - Oil & Lubricants</li>
                  <li>1314 - Inventory - Spare part</li>
                          </ul>
                        </li>
                  <li class="expanded"><b>14 - Prepayments and advances</b>

                        <ul>
                  <li>1411 - Prepayments to Vendors</li>
                  <li>1412 - Deposit Avtur</li>
                  <li>1413 - Office/Mess Rent</li>
                  <li>1414 - Insurance - Aircraft</li>
                  <li>1415 - Cash Advance to Employee</li>

                          </ul>
                        </li>
                  <li class="expanded"><b>15 - Prepaid Taxes</b>
                        <ul>
                  <li>1511 - Prepaid PPh 22</li>
                  <li>1512 - Prepaid PPh 23</li>
                  <li>1513 - Prepaid PPh 15</li>

                  <li>1514 - Prepaid Coporate Income Tax</li>
                  <li>1515 - VAT Input</li>
                          </ul>
                        </li>
                  <li class="expanded"><b>16 - Fixed Asset</b>
                        <ul>
                  <li>1611 - Land & Building</li>

                  <li>1612 - Aircraft</li>
                  <li>1613 - Aircraft Equipment</li>
                  <li>1614 - Vehicle</li>
                  <li>1615 - Office Equipment</li>
                          </ul>
                        </li>
                  <li class="expanded"><b>162 - Accumulated Depreciation</b>

                        <ul>
                  <li>1621 - Acc. Dep. - Building</li>
                  <li>1622 - Acc. Dep. - Aircraft</li>
                  <li>1623 - Acc. Dep. - Aircraft Equipment</li>
                  <li>1624 - Acc. Dep. - Vehicle</li>
                  <li>1625 - Acc. Dep. - Office Furniture</li>

                  <li>1701 - Constuction In Progress</li>
                          </ul>
                        </li>
                  <li class="expanded"><b>18 - Other Assets</b>
                        <ul>
                  <li>1801 - Preoperating Cost</li>
                  <li>1802 - Business Development Cost</li>

                  <li>1803 - Operating Licenses</li>
                          </ul>
                        </li>
                  <li class="expanded"><b>181 - Accumulated Amortization</b>
                        <ul>
                  <li>1811 - Acc. Amortization - Preoperating Cost</li>
                  <li>1812 - Acc. Amortization - Business Development Cost</li>

                  <li>1813 - Acc. Amortization - Operating Licenses</li>
                          </ul>
                        </li>
                  <li class="expanded"><b>19 - Refundable Deposits</b>
                        <ul>
                  <li>1911 - Refundable Deposits</li>
                          </ul>

                        </li>
                  <li class="expanded"><b>2 - Liabilities</b>
                        <ul>
                  <li class="expanded"><b>211 - Current Liabilities - Vendors</b>
                        <ul>
                  <li>2111 - Account Payable - Rupiah</li>
                  <li>2112 - Account Payable - US$</li>

                  <li>2113 - Account Payable - AU$</li>
                  <li>2114 - Account Payable - SG$</li>
                  <li>2115 - Account Payable - EUR</li>
                          </ul>
                        </li>
                  <li class="expanded"><b>212 - Current Liabilities - Affiliate</b>
                        <ul>

                  <li>2121 - Account Payable - Affiliate</li>
                          </ul>
                        </li>
                  <li class="expanded"><b>213 - Current Liabilities - Others</b>
                        <ul>
                  <li>2131 - Account Payable - Others</li>
                          </ul>

                        </li>
                  <li class="expanded"><b>22 - Current Liabilities - Customer Deposit</b>
                        <ul>
                  <li>2211 - Customer Deposit - Rupiah</li>
                  <li>2212 - Customer Deposit - US$</li>
                          </ul>
                        </li>

                  <li class="expanded"><b>23 - Current Liabilities - Tax Payable</b>
                        <ul>
                  <li>2311 - Tax Payable - PPh 21</li>
                  <li>2312 - Tax Payable - PPh 23</li>
                  <li>2313 - Tax Payable - PPh 4 (2)</li>
                  <li>2314 - Tax Payable - VAT</li>

                  <li>2315 - Tax Payable - PPh 25</li>
                  <li>2316 - Tax Payable - Corporate</li>
                          </ul>
                        </li>
                  <li class="expanded"><b>24 - Current Liabilities - Accruals</b>
                        <ul>
                  <li>2411 - Accrual</li>

                          </ul>
                        </li>
                  <li class="expanded"><b>25 - Current Liabilities - Bank Loan</b>
                        <ul>
                  <li>2511 - Short Term Bank Loan - Rupiah</li>
                  <li>2521 - Short Term Bank Loan - US$</li>
                          </ul>

                        </li>
                  <li class="expanded"><b>26 - Long Term Liabilities - Bank Loan</b>
                        <ul>
                  <li>2611 - Bank Loan - Rupiah</li>
                  <li>2612 - Bank Loan - US$</li>
                          </ul>
                        </li>

                  <li class="expanded"><b>27 - Long Term Liabilities - Sharholders</b>
                        <ul>
                  <li>2711 - Shareholder's Loan - Rupiah</li>
                  <li>2712 - Shareholder's Loan - US$</li>
                          </ul>
                        </li>
                  <li class="expanded"><b>28 - Current Liabilities – Deffered Tax</b>

                        <ul>
                  <li>2811 - Deffered Tax Liabilities</li>
                          </ul>
                        </li>
                  <li class="expanded"><b>29 - Long Term Liabilities - Others</b>
                        <ul>
                  <li>2911 - Other Loan - Rupiah</li>

                  <li>2912 - Other Loan - US$</li>
                  <li>2913 - Other Loan - EUR</li>
                          </ul>
                        </li>
                  <li class="expanded"><b>3 - Equity</b>
                        <ul>
                  <li class="expanded"><b>31 - Capital</b>

                        <ul>
                  <li>3111 - Equity</li>
                          </ul>
                        </li>
                  <li class="expanded"><b>32 - Retained Earnings</b>
                        <ul>
                  <li>3211 - Retained Earnings</li>

                          </ul>
                        </li>
                  <li class="expanded"><b>33 - Current Earnings</b>
                        <ul>
                  <li>3311 - Current Year Earnings</li>
                          </ul>
                        </li>
                  <li class="expanded"><b>4 - Revenue</b>

                        <ul>
                  <li>4111 - Revenue - Charter</li>
                  <li>4211 - Revenue - Block Seat</li>
                  <li>4311 - Revenue - Passenger</li>
                  <li>4411 - Revenue - Cargo</li>
                  <li>4511 - Revenue - Over</li>

                  <li>4611 - Revenue - Others</li>
                          </ul>
                        </li>
                  <li class="expanded"><b>5 - Cost of Revenue</b>
                        <ul>
                  <li class="expanded"><b>51 - COR - Salaries & Related Cost</b>
                        <ul>

                  <li>5111 - Salary</li>
                  <li>5112 - Allowances</li>
                  <li>5113 - Insurance</li>
                  <li>5114 - Pension</li>
                  <li>5115 - Termination</li>
                          </ul>

                        </li>
                  <li class="expanded"><b>52 - COR - Avtur</b>
                        <ul>
                  <li>5211 - Avtur</li>
                  <li>5212 - Oil & Lubicrant</li>
                          </ul>
                        </li>

                  <li class="expanded"><b>53 - COR - Spare parts & Maintenance</b>
                        <ul>
                  <li>5311 - Spare parts & Maintenance</li>
                  <li>5312 - Cargo & Shipment - Spares</li>
                          </ul>
                        </li>

                  <li class="expanded"><b>54 - COR - Aircraft Insurance</b>
                        <ul>
                  <li>5411 - Aircraft Insurance</li>
                          </ul>
                        </li>
                  <li class="expanded"><b>55 - COR - Handling & Landing Fee</b>
                        <ul>

                  <li>5511 - Handling & Landing Fee</li>
                          </ul>
                        </li>
                  <li class="expanded"><b>56 - COR - Depreciation</b>
                        <ul>
                  <li>5611 - Depreciation - Aircraft</li>
                  <li>5612 - Depreciation - Aircraft Equipment</li>

                          </ul>
                        </li>
                  <li class="expanded"><b>57 - COR - Rent</b>
                        <ul>
                  <li>5711 - Hanggar Rent</li>
                  <li>5811 - Blue Sky Network</li>
                          </ul>

                        </li>
                  <li class="expanded"><b>8 - General & Administrative Expenses</b>
                        <ul>
                  <li class="expanded"><b>81 - Salaries & Related Cost</b>
                        <ul>
                  <li>8101 - Salary</li>

                  <li>8102 - Allowances</li>
                  <li>8103 - Overtime</li>
                  <li>8104 - Medical</li>
                  <li>8105 - Insurance</li>
                  <li>8106 - Pension</li>
                  <li>8107 - Retirement Benefit</li>

                          </ul>
                        </li>
                  <li class="expanded"><b>82 - Office Expenses</b>
                        <ul>
                  <li>8201 - Office Supplies/Stationary</li>
                  <li>8202 - Telephone / Cellular Phone</li>
                  <li>8203 - Electricity & Water</li>

                  <li>8204 - Internet, Indovision, etc.</li>
                  <li>8205 - Photocopy</li>
                  <li>8206 - Stamp, Post, & Courier</li>
                  <li>8207 - Repair & Maintenance</li>
                  <li>8208 - Meals & Pantries</li>

                  <li>8209 - Donation</li>
                  <li>8210 - Entertainment</li>
                  <li>8211 - Insurance</li>
                  <li>8212 - Subscribe</li>
                  <li>8213 - Bank Charges</li>
                  <li>8214 - Training & Seminar</li>

                  <li>8215 - Consultant</li>
                  <li>8216 - Tax Expenses</li>
                  <li>8217 - Office/Mess Rent</li>
                  <li>8218 - Others</li>
                          </ul>
                        </li>
                  <li class="expanded"><b>83 - Travelling Expenses</b>

                        <ul>
                  <li>8301 - Ticket</li>
                  <li>8302 - Airfare & Airport Tax</li>
                  <li>8303 - Fuel</li>
                  <li>8304 - Vehicle Maintenance</li>
                  <li>8305 - Parking, Toll, Etc.</li>

                  <li>8306 - Taxi, Bus, Vehicle Rent, Etc.</li>
                  <li>8307 - Hotel Accomodation</li>
                          </ul>
                        </li>
                  <li class="expanded"><b>85 - Licenses & Retribution</b>
                        <ul>
                  <li>8501 - Working Permit</li>

                  <li>8502 - Licenses & Retribution</li>
                  <li>8505 - Flight Approval etc.</li>
                          </ul>
                        </li>
                  <li class="expanded"><b>86 - Depreciation & Amortization</b>
                        <ul>

                  <li>8601 - Depreciation - Vehicle</li>
                  <li>8602 - Depreciation - Office Furniture</li>
                  <li>8603 - Amortization</li>
                          </ul>
                        </li>
                  <li class="expanded"><b>89 - Sundries</b>
                        <ul>

                  <li>8901 - Sundries</li>
                  <li>8999 - Corporate Tax Expenses</li>
                          </ul>
                        </li>
                  <li class="expanded"><b>9 - Other Expenses / (Income)</b>
                        <ul>
                  <li class="expanded"><b>91 - Interest Income</b>

                        <ul>
                  <li>9101 - Interest Income - Rupiah</li>
                  <li>9102 - Interest Income - US$</li>
                          </ul>
                        </li>
                  <li class="expanded"><b>92 - Other Income</b>
                        <ul>

                  <li>9201 - Other Income</li>
                          </ul>
                        </li>
                  <li class="expanded"><b>93 - Interest Expenses</b>
                        <ul>
                  <li>9301 - Interest Expenses - Rupiah</li>
                  <li>9302 - Interest Expenses - US$</li>

                          </ul>
                        </li>
                  <li class="expanded"><b>94 - Other Expenses</b>
                        <ul>
                  <li>9401 - Other Expenses</li>
                          </ul>
                        </li>
                  <li class="expanded"><b>99 - Foreign Exchange</b>

                        <ul>
                  <li>9999 - Foreign Exchange</li>
      </ul>
    </div>

    <div id="markup">
	<ul>
            <li class="expanded">List 0
                <ul>

                    <li class="expanded">List 0-0
			<ul>
                            <li>item 0-0-0</li>
                            <li><a target="_new" href="www.elsewhere.com" title="go elsewhere">elsewhere</a></li>
			</ul>
                    </li>
		</ul>
            </li>

            <li>List 1
                <ul>
                    <li>List 1-0
                        <ul>
                            <li yuiConfig='{"type":"DateNode","editable":true}'>02/01/2009</li>
                            <li><span>item <strong>1-1-0</strong></span></li>
			</ul>
                    </li>

		</ul>
            </li>
	</ul>
    </div>
          <div id="userinfobox" style="display:block;position:fixed;bottom:10px;right:10px;">
<div id='footer'>          Logged as <b>Abdi Prasetya Gobel</b> on 11:51:39 - 27 April 2010 from IP 127.0.0.1<br>
            Last Login on  until  from IP <br>

Page generated in 0.0222 seconds with 7 queries      </div>
        </div>
          <input type="button" id="btnuserinfo" value=">" onClick="if(this.value=='<') { this.value='>';document.getElementById('userinfobox').style.position='fixed';document.getElementById('userinfobox').style.display='block';}	else { this.value='<';document.getElementById('userinfobox').style.position='static';document.getElementById('userinfobox').style.display='none';}">
                          <br><br>
                        </div>
                    </div>
                </div>
            </body>
        </html>

