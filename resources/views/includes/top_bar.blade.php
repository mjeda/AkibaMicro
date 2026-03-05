<!-- Topbar Start -->
<div class="navbar-custom">
    <div class="container-fluid">
        <ul class="list-unstyled topnav-menu float-end mb-0">

            @can('manage borrowers')
                <li class="d-none d-lg-block">
                    <form class="app-search" method="get" action="{{route('borrowers.search')}}">
                        <div class="app-search-box">
                            <div class="input-group">
                                <input type="text" name="keyword" class="form-control form-control"
                                       placeholder="Search...">
                                <button class="btn input-group-text" type="submit">
                                    <i class="fe-search"></i>
                                </button>
                            </div>
                        </div>
                    </form>
                </li>
            @endcan

            <li class="dropdown d-inline-block d-lg-none">
                <a class="nav-link dropdown-toggle arrow-none waves-effect waves-light" data-bs-toggle="dropdown"
                   href="#" role="button" aria-haspopup="false" aria-expanded="false">
                    <i class="fe-search noti-icon"></i>
                </a>
                <div class="dropdown-menu dropdown-lg dropdown-menu-end p-0">
                    {{--                    <form class="p-3">--}}
                    {{--                        <input type="text" class="form-control" placeholder="xxxxx ..." aria-label="Recipient's username">--}}
                    {{--                    </form>--}}
                </div>
            </li>


            <li class="dropdown notification-list topbar-dropdown">
                <a class="nav-link dropdown-toggle nav-user me-0 waves-effect waves-light" data-bs-toggle="dropdown"
                   href="#" role="button" aria-haspopup="false" aria-expanded="false">
                    <img src="{{asset('assets/images/users/dp.jpg')}}" alt="user-image" class="rounded-circle">
                    <span class="pro-user-name ms-1 text-capitalize">
                        {{ Auth::user()->username }} <i class="mdi mdi-chevron-down"></i>
                    </span>
                </a>
                <div class="dropdown-menu dropdown-menu-end profile-dropdown ">
                    <!-- item-->
                    <div class="dropdown-header noti-title">
                        <h6 class="text-overflow m-0">Welcome !</h6>
                    </div>

                    <!-- item-->
                    <a href="{{ route('user.profile') }}" class="dropdown-item notify-item">
                        <i class="fe-user"></i>
                        <span>My Account</span>
                    </a>

                    <!-- item-->
                    <a href="{{ route('change.password') }}" class="dropdown-item notify-item">
                        <i class="fe-lock"></i>
                        <span>Change Password</span>
                    </a>

                    <div class="dropdown-divider"></div>

                    <!-- item-->
                    <a href="auth-logout.html" class="dropdown-item notify-item">
                        <form method="post" action="{{route('logout')}}">
                            @csrf
                            <button class="dropdown-item" type="submit">
                                <i class="fe-log-out"></i>
                                <span>Logout</span>
                            </button>
                        </form>
                    </a>

                </div>
            </li>
        </ul>

        <!-- LOGO -->
        <div class="logo-box">
            <h2 class="text-light">TAQWA<span class="text-success"> MICROFINANCE</span></h2>
        </div>

        <ul class="list-unstyled topnav-menu topnav-menu-left mb-0">

            <li>
                <!-- Mobile menu toggle (Horizontal Layout)-->
                <a class="navbar-toggle nav-link" data-bs-toggle="collapse" data-bs-target="#topnav-menu-content">
                    <div class="lines">
                        <span></span>
                        <span></span>
                        <span></span>
                    </div>
                </a>
                <!-- End mobile menu toggle-->
            </li>

        </ul>

        <div class="clearfix"></div>

    </div>

</div>
<!-- end Topbar -->

<div class="topnav">
    <div class="container-fluid">
        <nav class="navbar navbar-light navbar-expand-lg topnav-menu">

            <div class="collapse navbar-collapse" id="topnav-menu-content">
                <ul class="navbar-nav">
                    <li class="nav-item dropdown">
                        <a class="nav-link arrow-none" href="/" id="topnav-dashboard" role="button"
                           aria-haspopup="true" aria-expanded="false">
                            <i class="mdi mdi-view-dashboard me-1"></i> Dashboard
                        </a>

                    </li>


                    @canany(['create borrower', 'manage borrowers'])
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle arrow-none" href="#" id="topnav-ui" role="button"
                               data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fa fa-users me-1"></i> Borrowers
                                <div class="arrow-down"></div>
                            </a>

                            <div class="dropdown-menu mega-dropdown-menu" aria-labelledby="topnav-ui">
                                <div class="row">
                                    <div class="col-lg-4">
                                        <div>
                                            @can('create borrower')
                                                <a href="{{route('borrower.create')}}" class="dropdown-item">Create
                                                    Borrower</a>
                                            @endcan

                                            @can('manage borrowers')
                                                <a href="{{route('borrower.index')}}" class="dropdown-item">Manage
                                                    Borrowers</a>
                                            @endcan
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </li>
                    @endcanany


                    @canany(['create product', 'manage products', 'process loan', 'manage loans', 'loan calculator'])
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle arrow-none" href="#" id="topnav-apps" role="button"
                               data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fa fa-hand-holding-usd"></i> Products
                                <div class="arrow-down"></div>
                            </a>


                            <div class="dropdown-menu" aria-labelledby="topnav-pages">
                                @canany(['process loan', 'create loan', 'manage loans', 'loan calculator'])
                                <div class="dropdown">
                                    <a class="dropdown-item dropdown-toggle arrow-none" href="#" id="topnav-auth"
                                       role="button" data-bs-toggle="dropdown" aria-haspopup="true"
                                       aria-expanded="false">
                                        Loans
                                        <div class="arrow-down"></div>
                                    </a>
                                    <div class="dropdown-menu" aria-labelledby="topnav-auth">
                                        @can('manage loan applications')
                                            <a href="{{ route('loan.index') }}" class="dropdown-item">Loan
                                                Applications</a>
                                        @endcan
                                        @can('create product')
                                            <a href="{{ route('product.create', 'loan') }}" class="dropdown-item">Create
                                                Loan</a>
                                        @endcan
                                        @can('manage products')
                                            <a href="{{ route('product.index', 'loan') }}" class="dropdown-item">Manage
                                                Loans</a>
                                        @endcan
                                        @can('loan calculator')
                                            <a href="{{ route('loan.calculator') }}" class="dropdown-item">Loan
                                                Calculator</a>
                                        @endcan
                                    </div>
                                </div>
                                @endcanany

                                @canany(['create product' ,'manage products'])
                                <div class="dropdown">
                                    <a class="dropdown-item dropdown-toggle arrow-none" href="#" id="topnav-auth"
                                       role="button" data-bs-toggle="dropdown" aria-haspopup="true"
                                       aria-expanded="false">
                                        Deposits
                                        <div class="arrow-down"></div>
                                    </a>
                                    <div class="dropdown-menu" aria-labelledby="topnav-auth">
                                        @can('create product')
                                            <a href="{{ route('product.create', 'deposit') }}" class="dropdown-item">Create
                                                Deposit</a>
                                        @endcan

                                        @can('manage products')
                                            <a href="{{ route('product.index', 'deposit') }}" class="dropdown-item">Manage
                                                Deposit</a>
                                        @endcan
                                    </div>
                                </div>

                                <div class="dropdown">
                                    <a class="dropdown-item dropdown-toggle arrow-none" href="#" id="topnav-auth"
                                       role="button" data-bs-toggle="dropdown" aria-haspopup="true"
                                       aria-expanded="false">
                                        Savings
                                        <div class="arrow-down"></div>
                                    </a>
                                    <div class="dropdown-menu" aria-labelledby="topnav-auth">
                                        @can('create product')
                                            <a href="{{ route('product.create', 'saving') }}" class="dropdown-item">Create
                                                Saving</a>
                                        @endcan
                                        @can('manage products')
                                            <a href="{{ route('product.index', 'saving') }}" class="dropdown-item">Manage
                                                Savings</a>
                                        @endcan
                                    </div>
                                </div>
                                @endcanany

                            </div>

                        </li>
                    @endcanany

                    @canany(['create branch', 'manage branches'])
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle arrow-none" href="#" id="topnav-components" role="button"
                               data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fa fa-code-branch"></i> Branches
                                <div class="arrow-down"></div>
                            </a>
                            <div class="dropdown-menu" aria-labelledby="topnav-components">
                                @can('create branch')
                                    <a href="{{ route('branch.create') }}" class="dropdown-item">Create Branch</a>
                                @endcan
                                @can('manage branches')
                                    <a href="{{ route('branch.index') }}" class="dropdown-item">Manage Branch</a>
                                @endcan
                            </div>
                        </li>
                    @endcanany


                    @canany(['create entry','view entries','create income', 'manage incomes', 'create expense','process expense', 'bank transfer',
 'create asset', 'manage assets'])
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle arrow-none" href="#" id="topnav-components" role="button"
                               data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fa fa-building"></i> Finance
                                <div class="arrow-down"></div>
                            </a>
                            <div class="dropdown-menu" aria-labelledby="topnav-components">

                                @canany(['view entries', 'manage accounts'])
                                <div class="dropdown">
                                    <a class="dropdown-item dropdown-toggle arrow-none" href="#" id="topnav-auth"
                                       role="button" data-bs-toggle="dropdown" aria-haspopup="true"
                                       aria-expanded="false">
                                        Accounting
                                        <div class="arrow-down"></div>
                                    </a>
                                    <div class="dropdown-menu" aria-labelledby="topnav-auth">
                                        @can('view entries')
                                            <a href="{{route('journal.index')}}" class="dropdown-item">Journal
                                                Entries</a>
                                        @endcan
                                        @can('manage accounts')
                                            <a href="{{route('account.index')}}" class="dropdown-item">Chart of
                                                Accounts</a>
                                        @endcan
                                    </div>
                                </div>

                                @endcanany

                                @canany(['create income', 'manage incomes'])
                                <div class="dropdown">
                                    <a class="dropdown-item dropdown-toggle arrow-none" href="#" id="topnav-auth"
                                       role="button" data-bs-toggle="dropdown" aria-haspopup="true"
                                       aria-expanded="false">
                                        Incomes
                                        <div class="arrow-down"></div>
                                    </a>
                                    <div class="dropdown-menu" aria-labelledby="topnav-auth">
                                        @can('create income')
                                            <a href="{{route('income.create')}}" class="dropdown-item">Create Income</a>
                                        @endcan
                                        @can('manage incomes')
                                            <a href="{{route('income.index')}}" class="dropdown-item">Manage Incomes</a>
                                        @endcan
                                    </div>
                                </div>
                                @endcanany

                               @canany(['create expense','process expenses','manage expenses'])
                                <div class="dropdown">
                                    <a class="dropdown-item dropdown-toggle arrow-none" href="#" id="topnav-auth"
                                       role="button" data-bs-toggle="dropdown" aria-haspopup="true"
                                       aria-expanded="false">
                                        Expenses
                                        <div class="arrow-down"></div>
                                    </a>
                                    <div class="dropdown-menu" aria-labelledby="topnav-auth">
                                        @can('create expense')
                                            <a href="{{route('voucher.create')}}" class="dropdown-item">Create
                                                Voucher</a>
                                        @endcan
                                        @can('process expense')
                                            <a href="{{route('voucher.index')}}" class="dropdown-item">Manage
                                                Vouchers</a>
                                        @endcan
                                        @can('manage expenses')
                                            <a href="{{route('expenses.index')}}" class="dropdown-item">Manage
                                                Expenses</a>
                                        @endcan
                                    </div>
                                </div>
                                    @endcanany

                                    @canany(['bank transfer'])
                                <div class="dropdown">
                                    <a class="dropdown-item dropdown-toggle arrow-none" href="#" id="topnav-auth"
                                       role="button" data-bs-toggle="dropdown" aria-haspopup="true"
                                       aria-expanded="false">
                                        Banking
                                        <div class="arrow-down"></div>
                                    </a>
                                    <div class="dropdown-menu" aria-labelledby="topnav-auth">
                                        @can('bank transfer')
                                            <a href="{{route('transfer.index')}}" class="dropdown-item">Transfer</a>
                                        @endcan
                                    </div>
                                </div>
                                    @endcanany

                               @canany(['create asset', 'manage assets'])
                                <div class="dropdown">
                                    <a class="dropdown-item dropdown-toggle arrow-none" href="#" id="topnav-auth"
                                       role="button" data-bs-toggle="dropdown" aria-haspopup="true"
                                       aria-expanded="false">
                                        Fixed Assets
                                        <div class="arrow-down"></div>
                                    </a>
                                    <div class="dropdown-menu" aria-labelledby="topnav-auth">
                                        @can('create asset')
                                            <a href="{{route('asset.create')}}" class="dropdown-item">Create Asset</a>
                                        @endcan
                                        @can('manage assets')
                                            <a href="{{route('asset.index')}}" class="dropdown-item">Manage Assets</a>
                                        @endcan
                                    </div>
                                </div>

                               @endcanany


                            </div>
                        </li>

                    @endcanany

                    @can('sending messages')
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle arrow-none" href="#" id="topnav-components" role="button"
                               data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fa fa-envelope"></i> Messaging
                                <div class="arrow-down"></div>
                            </a>
                            <div class="dropdown-menu" aria-labelledby="topnav-components">
                                <a href="{{ route('message.create') }}" class="dropdown-item">Create Message</a>
                                <a href="{{ route('message.index') }}" class="dropdown-item">Manage Messages</a>
                            </div>
                        </li>
                    @endcan

                    @canany(['borrowers ledger', 'trial balance','balance sheet', 'P/L statement', 'outstanding loans', 'overdue repayments'])
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle arrow-none" href="#" id="topnav-pages" role="button"
                               data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fa fa-chart-line"></i> Reports
                                <div class="arrow-down"></div>
                            </a>
                            <div class="dropdown-menu" aria-labelledby="topnav-pages">

                                @canany(['borrowers ledger', 'outstanding loans', 'overdue repayments', 'account summary'])
                                <div class="dropdown">
                                    <a class="dropdown-item dropdown-toggle arrow-none" href="#" id="topnav-auth"
                                       role="button" data-bs-toggle="dropdown" aria-haspopup="true"
                                       aria-expanded="false">
                                        General Reports
                                        <div class="arrow-down"></div>
                                    </a>
                                    <div class="dropdown-menu" aria-labelledby="topnav-auth">
                                        @can('collection')
                                            <a href="{{route('reports.user.collection')}}" class="dropdown-item">Collection</a>
                                        @endcan
                                        @can('collection details')
                                            <a href="{{route('reports.user.collection.details')}}" class="dropdown-item">Collection Details</a>
                                        @endcan
                                        @can('account summary')
                                            <a href="{{route('reports.account.summary')}}" class="dropdown-item">Account Summary</a>
                                        @endcan
                                        @can('borrowers ledger')
                                            <a href="{{route('reports.borrowers.ledger')}}" class="dropdown-item">Borrowers
                                                Ledger</a>
                                        @endcan
                                        @can('outstanding loans')
                                            <a href="{{route('reports.loan.outstanding')}}" class="dropdown-item">Outstanding
                                                Loans</a>
                                        @endcan

                                        @can('overdue repayments')
                                            <a href="{{route('reports.overdue.repayment')}}" class="dropdown-item">Overdue
                                                Repayments</a>
                                        @endcan
                                    </div>
                                </div>
                                @endcanany

                                @canany(['P/L statement', 'balance Sheet' , 'trial Balance'])
                                <div class="dropdown">
                                    <a class="dropdown-item dropdown-toggle arrow-none" href="#" id="topnav-auth"
                                       role="button" data-bs-toggle="dropdown" aria-haspopup="true"
                                       aria-expanded="false">
                                        Financial Reports
                                        <div class="arrow-down"></div>
                                    </a>
                                    <div class="dropdown-menu" aria-labelledby="topnav-auth">
                                        @can('P/L statement')
                                            <a href="{{route('reports.pl_statement')}}" class="dropdown-item">PL
                                                Statement</a>
                                        @endcan

                                        @can('balance Sheet')
                                            <a href="{{route('reports.balance_sheet')}}" class="dropdown-item">Balance
                                                Sheet</a>
                                        @endcan

                                        @can('trial Balance')
                                            <a href="{{route('reports.trial_balance')}}" class="dropdown-item">Trial
                                                Balance</a>
                                        @endcan
                                        {{--                                    <a href="auth-recoverpw.html" class="dropdown-item">Statement of Accounts</a>--}}
                                    </div>
                                </div>
                                @endcanany

                            </div>
                        </li>
                    @endcanany

                    @canany(['manage users', 'manage options', 'create options'])
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle arrow-none" href="#" id="topnav-layout" role="button"
                               data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fa fa-cogs"></i> Settings
                                <div class="arrow-down"></div>
                            </a>
                            <div class="dropdown-menu" aria-labelledby="topnav-layout">

                                @can('manage users')
                                    <a href="{{ route('user.index') }}" class="dropdown-item">Users</a>
                                @endcan
                                @can('manage options')
                                    <a href="{{route('option.index')}}" class="dropdown-item">Options</a>
                                @endcan
                                {{--                            <a href="layouts-preloader.html" class="dropdown-item">Data Master</a>--}}
                                {{--                            <a href="layouts-preloader.html" class="dropdown-item">System Log</a>--}}
                            </div>
                        </li>

                    @endcanany
                </ul> <!-- end navbar-->
            </div> <!-- end .collapsed-->
        </nav>
    </div> <!-- end container-fluid -->
</div> <!-- end topnav-->
