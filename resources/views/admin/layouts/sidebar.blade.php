<!-- Two Col Sidebar -->
		<div class="two-col-sidebar" id="two-col-sidebar">
			<div class="sidebar sidebar-twocol">
		            @php
					  $tenant = request()->tenant; 
				   @endphp
				<div class="sidebar-right">
					<div class="sidebar-logo mb-3">
						<div class="dropdown">
							<a href="javascript:void(0);" class="d-inline-flex align-items-center fw-medium"  data-bs-toggle="dropdown">
								<div class="avatar avatar-xs avatar-rounded me-1">
									@if(!empty($tenant->favicon))
									  <img src="{{ Storage::disk('s3')->url($tenant->favicon) }}" class="img-fluid" alt="store">
									@else
									  <img src="{{ asset('adminAssests/img/chalologo.jpg') }}" class="img-fluid" alt="store">
									@endif
                                </div>
                               {{$tenant->name}}<i class="icon-chevrons-up-down ms-2"></i>
							</a>
							{{-- <ul class="dropdown-menu p-3 mt-3">
								<li>
									<a class="dropdown-item d-flex align-items-center" href="javascript:void(0);">
                                        <div class="avatar avatar-xs avatar-rounded me-2">
                                            <img src="{{ asset('adminAssests/img/chalologo.jpg') }}" alt="store" class="img-fluid">
                                        </div>
                                        Chalo 2
                                    </a>
								</li>
								<li>
									<a class="dropdown-item d-flex align-items-center" href="javascript:void(0);">
                                        <div class="avatar avatar-xs avatar-rounded me-2">
                                            <img src="{{ asset('adminAssests/img/chalologo.jpg') }}" alt="store" class="img-fluid">
                                        </div>
                                        Chalo 3
                                    </a>
								</li>
								<li>
									<a class="dropdown-item d-flex align-items-center" href="javascript:void(0);">
                                        <div class="avatar avatar-xs avatar-rounded me-2">
                                            <img src="{{ asset('adminAssests/img/chalologo.jpg') }}" alt="store" class="img-fluid">
                                        </div>
                                       Chalo 4
                                    </a>
								</li>
							</ul> --}}
						</div>                       

                        <!-- Sidebar Toggle Button -->
                        <button class="sidenav-toggle-btn btn border-0 p-0" id="toggle_btn"> 
                            <i class="icon-panel-right-open fs-16"></i>
                        </button>

                        <!-- Sidebar Close Button -->
                        <button class="sidebar-close">
                            <i class="icon-x align-middle"></i>
                        </button>
					</div>
					<div class="sidebar-scroll">
						<div class="tab-content" id="tab-content">
							<div class="tab-pane fade show active" id="dashboard">
								<ul>
								@if((strtolower($tenant->latestBilling->plan_for) == "pos") )
									@include('admin.layouts.components.pos')
								@elseif((strtolower($tenant->latestBilling->plan_for) == "pos-normal") )
									@include('admin.layouts.components.normalpos')
								@elseif((strtolower($tenant->latestBilling->plan_for) == "menu") )
										@include('admin.layouts.components.menu')
								@endif
									<li><a class="text-danger" href="{{ route('admin.logout') }}"> <i class="icon-log-out text-danger"></i> <span> Sign out</span></a></li>
									
								</ul>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
		<!-- End Two Col Sidebar -->