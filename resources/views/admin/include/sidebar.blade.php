        <!--**********************************
            Sidebar start
        ***********************************-->
        <div class="dlabnav">
            <div class="dlabnav-scroll">
				<ul class="metismenu" id="menu">

                    <li><a href="{{ route('admin.dashboard') }}" class="" aria-expanded="false">
							<i class="fas fa-home"></i>
							<span class="nav-text">Dashboard</span>
						</a>
					</li>
					
				
					<li><a href="{{ route('news.index') }}" class="" aria-expanded="false">
						<i class="fas fa-clone"></i>
							<span class="nav-text">News & Event Detail</span>
						</a>
					</li>
					
				
					<li><a href="{{ route('jobs.index') }}" class="" aria-expanded="false">
						<i class="fas fa-address-card"></i>
							<span class="nav-text">Career</span>
						</a>
					</li>
					
				
					
				
					<li><a class="has-arrow " href="javascript:void()" aria-expanded="false">
						<i class="fas fa-file"></i>
							<span class="nav-text">Gallery</span>
						</a>
                        <ul aria-expanded="false">
							<li><a href="{{ route('imageGallery.index') }}">Image gallery</a></li>
							<li><a href="{{ route('videoGallery.index') }}">Video gallery</a></li>
                        </ul>
                    </li>
				
                    
                     <li><a href="{{ route('password.change') }}" class="" aria-expanded="false">
							<i class="fa fa-unlock-alt"></i>
							<span class="nav-text">Change password</span>
						</a>
					</li>
                    
                    

                </ul>
				
	
			</div>
        </div>
        <!--**********************************
            Sidebar end
        ***********************************-->