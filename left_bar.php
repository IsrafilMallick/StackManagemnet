<script type="text/javascript">
var win = null;
function NewWindow(mypage,myname,w,h,scroll){
LeftPosition = (screen.width) ? (screen.width-w)/2 : 0;
TopPosition = (screen.height) ? (screen.height-h)/2 : 0;
settings =
'height='+h+',width='+w+',top='+TopPosition+',left='+LeftPosition+',scrollbars='+scroll+',resizable'
win = window.open(mypage,myname,settings)
}

function openIntegration(a,b,c){
   a=window.open(a,"_blank",b,!1);
   2==c?a.moveTo(0,0):0==c&&(a.moveTo(0,0),a.resizeTo(self.screen.width,self.screen.height))
}
</script>
<aside class="left-side sidebar-offcanvas">
    <section class="sidebar">
        <div class="user-panel">
            <div class="pull-left image"></div>
            <div class="pull-left info">
                <p>Hello, <?php echo $UserActualName;?></p>
                <a href="#"><i class="fa fa-circle text-success"></i> Online</a>
            </div>
        </div>
        <ul class="sidebar-menu">
            <li class="active"><a href="index.php"><i class="fa fa-home fa-lg"></i> <span>Home</span></a></li>
            <li class="treeview">
                <a href="#"><i class="fa fa-edit fa-lg"></i> <span><b>Entry</b></span><i class="fa fa-angle-left pull-right"></i></a>
                <ul class="treeview-menu">
                	<?php if($userlevel<0){?>
                    <li class="treeview">
                        <a href="#"><i class="fa fa-user-secret"></i> <span>Super Admin</span><i class="fa fa-angle-left pull-right"></i></a>
                        <ul class="treeview-menu">
                    		<li><a href="QueryMaker.php" target="_blank"><i class="fa fa-database"></i> Make Query</a></li>
                    		<li><a href="BankEntry.php"><i class="fa fa-university"></i> Bank Entry</a></li>
                    		<li><a href="PostOfficeEntry.php"><i class="fa fa-envelope"></i> Post Office Entry</a></li>
                        </ul>
                    </li>
                    <?php }?>
                    <li><a href="ReferenceEntry.php"><i class="fa fa-user"></i> Reference Entry</a></li>
                    <li><a href="CustomerEntry.php"><i class="fa fa-users"></i> Customer Entry</a></li>
                    <li><a href="SupplierEntry.php"><i class="fa fa-edit"></i> Supplier Entry</a></li>
                </ul>
            </li>
            <li class="treeview">
                <a href="#"><i class="fa fa-university"></i> <span>Company</span><i class="fa fa-angle-left pull-right"></i></a>
                <ul class="treeview-menu">
                    <li><a href="CompanyTypeEntry.php"><i class="fa fa-edit"></i> Company Type Entry</a></li>
                    <li><a href="CompanyEntry.php"><i class="fa fa-edit"></i> Company Entry</a></li>
                </ul>
            </li>
            <li class="treeview">
                <a href="#"><i class="fa fa-tint fa-lg"></i> <span>Product</span><i class="fa fa-angle-left pull-right"></i></a>
                <ul class="treeview-menu">
                    <li><a href="ProductEntry.php"><i class="fa fa-edit"></i> Product Entry</a></li>
                </ul>
            </li>
            <li class="treeview">
                <a href="#"><i class="fa fa-briefcase"></i> <span>Stock</span><i class="fa fa-angle-left pull-right"></i></a>
                <ul class="treeview-menu">
                    <li><a href="StockEntry.php"><i class="fa fa-edit"></i>Stock Entry</a></li>
                    <li><a href="StockShift.php"><i class="fa fa-truck"></i>Shift to Godown</a></li>
                    <li><a href="StockList.php"><i class="fa fa-list-ol"></i>Stock List</a></li>
                </ul>
            </li>
            <li class="treeview">
                <a href="#"><i class="fa fa-truck fa-lg"></i> <span>Sale</span><i class="fa fa-angle-left pull-right"></i></a>
                <ul class="treeview-menu">
                    <li><a href="SaleEntry.php"><i class="fa fa-truck"></i> Sale Entry</a></li>
                    <li><a href="SaleList.php"><i class="fa fa-list-ol"></i> Sale List</a></li>
                </ul>
            </li>
            <?php if($userlevel<0){?>
            <li class="treeview">
                <a href="#"><i class="fa fa-briefcase fa-lg"></i> <span>Accounts</span><i class="fa fa-angle-left pull-right"></i></a>
                <ul class="treeview-menu">
                    <li class="treeview">
                        <a href="#"><i class="fa fa-cog"></i><span>Setup</span><i class="fa fa-angle-left pull-right"></i></a>
                        <ul class="treeview-menu">
                            <li><a href="AccountGroup.php"><i class="fa fa-users"></i> Group Head</a></li>
                            <li><a href="LedgerHead.php"><i class="fa fa-database"></i> Ledger Head</a></li>
                            <li><a href="OpeningBalance.php"><i class="fa fa-folder-open"></i> Opening Balance</a></li>
                        </ul>
                    </li>
                    <li class="treeview">
                        <a href="#"><i class="fa fa-edit"></i> <span>Entrys</span><i class="fa fa-angle-left pull-right"></i></a>
                        <ul class="treeview-menu">
                            <li><a href="income.php"><i class="fa fa-briefcase"></i> Receive Entry</a></li>
                            <li><a href="expense.php"><i class="fa fa-credit-card"></i> Payment Entry</a></li>
                            <li><a href="contra.php"><i class="fa fa-credit-card"></i> Contra Entry</a></li>
                            <li><a href="journal.php"><i class="fa fa-credit-card"></i> Journal Entry</a></li>
                        </ul>
                    </li>
                    <li class="treeview">
                        <a href="#"><i class="fa fa-edit"></i> <span>Reports</span><i class="fa fa-angle-left pull-right"></i></a>
                        <ul class="treeview-menu">
                            <li><a href="cash_book.php"><i class="fa fa-book"></i> Cash Book</a></li>
                            <li><a href="bank_book.php"><i class="fa fa-university"></i> Bank Book</a></li>
                            <li><a href="day_book.php"><i class="fa fa-calendar"></i> Day Book</a></li>
                            <li><a href="ledger_book.php"><i class="fa fa-book"></i> Ledger Book</a></li>
                            <li><a href="income_expense.php"><i class="fa fa-pie-chart"></i> Income & Expenditure</a></li>
                            <li><a href="bal_sheet.php"><i class="fa fa-pie-chart"></i> Balance Sheet</a></li>
                            <li><a href="reconciliation_list.php"><i class="fa fa-pie-chart"></i> Reconciliation</a></li>
                            <li><a href="account_group_dtl.php"><i class="fa fa-print"></i> Group Print</a></li>
                            <li><a href="trans_list.php"><i class="fa fa-list-ol"></i> Transaction List</a></li>
                        </ul>
                    </li>
                </ul>
            </li>
            <?php }?>
            <?php if($userlevel<0){?>
            <li class="treeview">
                <a href="#"><i class="fa fa-line-chart fa-lg"></i> <span>GST Report</span><i class="fa fa-angle-left pull-right"></i></a>
                <ul class="treeview-menu">
                	<li class="treeview">
                        <a href="#"><i class="fa fa-file"></i> <span>GSTR-1</span><i class="fa fa-angle-left pull-right"></i></a>
                        <ul class="treeview-menu">
                            <li><a href="B2B_Sez_De.php"><i class="fa fa-file-o"></i> 4A, 4B, 6B, 6C - B2B, SEZ, DE Invoices</a></li>
                            <li><a href="#"><i class="fa fa-file-o"></i> 5A - B2C (Large) Invoices</a></li>
                            <li><a href="#"><i class="fa fa-file-o"></i> 6A - Exports Invoices</a></li>
                            <li><a href="B2C_Others.php"><i class="fa fa-file-o"></i> 7 - B2C (Others)</a></li>
                            <li><a href="#"><i class="fa fa-file-o"></i> 8A, 8B, 8C, 8D - Nil Rated, Exempted and Non-GST Supplies</a></li>
                            <li><a href="#"><i class="fa fa-file-o"></i> 9B - Credit / Debit Notes (Registered)</a></li>
                            <li><a href="#"><i class="fa fa-file-o"></i> 9B - Credit / Debit Notes (Unregistered)</a></li>
                            <li><a href="#"><i class="fa fa-file-o"></i> 11A(1), 11A(2) - Tax Liability (Advances Received)</a></li>
                            <li><a href="#"><i class="fa fa-file-o"></i> 11B(1), 11B(2) - Adjustment of Advances</a></li>
                            <li><a href="#"><i class="fa fa-file-o"></i> 12 - HSN - wise summary of outward supplies</a></li>
                            <li><a href="#"><i class="fa fa-file-o"></i> 13 - Documents issued during the tax period</a></li>
                        </ul>
                    </li>
                </ul>
            </li>
            <?php }?>
            <li class="treeview">
                <a href="#"><i class="fa fa-cogs fa-lg"></i> <span>System Setup</span><i class="fa fa-angle-left pull-right"></i></a>
                <ul class="treeview-menu">
                	<?php if($userlevel<0){?>
                    <li><a href="user_type.php"><i class="fa fa-cog fa-spin"></i> User Type</a></li>
                    <li><a href="user_reg.php"><i class="fa fa-registered"></i> User Registration</a></li>
					<li><a href="dzsfsfsf.php"><i class="fa fa-credit-card"></i> Change Password</a></li>
                    <?php }?>
					<li><a href="logout.php"><i class="fa fa-credit-card"></i> Logout</a></li>
                </ul>
            </li>
        </ul>
    </section>
</aside>