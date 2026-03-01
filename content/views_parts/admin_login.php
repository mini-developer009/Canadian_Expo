<div class="row justify-content-center mt-5 mb-5">
    <div class="col-md-5 col-sm-10">
        <div class="card border-0 shadow-lg" style="border-radius: 10px; overflow: hidden;">
            
            <div class="card-header text-center border-0" style="background-color: #1A237E; padding: 30px 20px;">
                <h3 class="mb-0 text-white" style="font-weight: 700;">Admin Portal</h3>
                <p class="text-light mb-0" style="opacity: 0.8; font-size: 14px;">Log in to manage orders</p>
            </div>

            <div class="card-body" style="padding: 40px 30px; background-color: #ffffff;">
                
                <?php if(!empty($prms_in_view['admin_data']['error'])): ?>
                    <div class="alert text-center" style="background-color: #f8d7da; color: #C62828; border: none; font-weight: 600;">
                        <?php echo $prms_in_view['admin_data']['error']; ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="<?php echo ROOT_URL; ?>showorder">
                    <div class="form-group mb-4">
                        <label style="color: #333333; font-weight: 600;">Email Address</label>
                        <input type="email" name="email" class="form-control form-control-lg" required placeholder="admin@domain.com" style="border-radius: 5px; border: 1px solid #ddd;">
                    </div>
                    
                    <div class="form-group mb-4">
                        <label style="color: #333333; font-weight: 600;">Password</label>
                        <input type="password" name="password" class="form-control form-control-lg" required placeholder="••••••••" style="border-radius: 5px; border: 1px solid #ddd;">
                    </div>

                    <button type="submit" name="login_submit" class="btn btn-block btn-lg mt-4 w-100" style="background-color: #C62828; color: #ffffff; font-weight: 600; border-radius: 30px; transition: background-color 0.3s;">
                        SECURE LOGIN
                    </button>
                </form>
            </div>

        </div>
    </div>
</div>