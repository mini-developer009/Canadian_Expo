<div class="row px-md-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4 mt-3">
            <div>
                <h2 style="color: #1A237E; font-weight: 700;">Order Management</h2>
                <div style="width: 60px; height: 3px; background-color: #C62828;"></div>
            </div>
            <a href="<?php echo ROOT_URL; ?>showorder?logout=true" class="btn text-white shadow-sm" style="background-color: #C62828; border-radius: 30px; padding: 10px 25px; font-weight: 600;">
                <i class="fa fa-sign-out mr-2"></i> Logout
            </a>
        </div>

        <div class="card border-0 shadow-sm" style="border-radius: 8px; overflow: hidden;">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0" style="background-color: #ffffff; min-width: 1000px;">
                        
                        <thead style="background-color: #1A237E; color: #ffffff;">
                            <tr>
                                <th style="padding: 15px 20px; font-weight: 600; border: none;">Order #</th>
                                <th style="padding: 15px 20px; font-weight: 600; border: none;">Customer</th>
                                <th style="padding: 15px 20px; font-weight: 600; border: none;">Product Requested</th>
                                <th style="padding: 15px 20px; font-weight: 600; border: none;">City</th>
                                <th style="padding: 15px 20px; font-weight: 600; border: none; text-align: center;">Action</th>
                            </tr>
                        </thead>
                        
                        <tbody>
                            <?php if(!empty($prms_in_view['admin_data']['orders'])): ?>
                                <?php foreach($prms_in_view['admin_data']['orders'] as $order): ?>
                                    <tr style="border-bottom: 1px solid #f0f0f0;">
                                        
                                        <td style="padding: 15px 20px; font-weight: 600; vertical-align: middle;">
                                            #<?php echo $order['id']; ?>
                                        </td>
                                        
                                        <td style="padding: 15px 20px; vertical-align: middle;">
                                            <div style="color: #1A237E; font-weight: 600;">
                                                <?php echo htmlspecialchars($order['name'] ?? 'N/A'); ?>
                                            </div>
                                            <div style="font-size: 13px; color: #666;">
                                                <i class="fa fa-envelope-o text-danger"></i> <?php echo htmlspecialchars($order['email'] ?? 'N/A'); ?>
                                            </div>
                                        </td>

                                        <td style="padding: 15px 20px; vertical-align: middle;">
                                            <span style="font-weight: 500; color: #333;">
                                                <?php echo htmlspecialchars($order['linked_product_name'] ?? 'Unknown Product'); ?>
                                            </span><br>
                                            <span style="font-size: 12px; color: #888;">
                                                Qty: <?php echo htmlspecialchars($order['product_qty'] ?? '1'); ?>
                                                <?php if(!empty($order['linked_unit_abbreviation'])): ?>
                                                    &nbsp;<?php echo htmlspecialchars($order['linked_unit_abbreviation']); ?>
                                                <?php endif; ?>
                                            </span>
                                        </td>

                                        <td style="padding: 15px 20px; color: #666666; font-size: 14px; vertical-align: middle;">
                                            <?php echo htmlspecialchars($order['linked_city_name'] ?? 'N/A'); ?>
                                        </td>

                                        <td style="padding: 15px 20px; vertical-align: middle; text-align: center;">
                                            <button type="button" class="btn btn-sm text-white" 
                                                style="background-color: #1A237E; border-radius: 4px;" 
                                                data-bs-toggle="modal" data-bs-target="#orderModal<?php echo $order['id']; ?>"
                                                data-toggle="modal" data-target="#orderModal<?php echo $order['id']; ?>">
                                                <i class="fa fa-eye"></i> View Details
                                            </button>
                                        </td>

                                    </tr>

                                    <!-- ORDER DETAIL MODAL -->
                                    <div class="modal fade" id="orderModal<?php echo $order['id']; ?>" tabindex="-1" aria-labelledby="orderModalLabel<?php echo $order['id']; ?>" aria-hidden="true">
                                        <div class="modal-dialog modal-lg modal-dialog-centered">
                                            <div class="modal-content" style="border: none; border-radius: 10px; overflow: hidden;">
                                                
                                                <div class="modal-header" style="background-color: #1A237E; color: white; border-bottom: none; padding: 20px 30px;">
                                                    <h5 class="modal-title mb-0" id="orderModalLabel<?php echo $order['id']; ?>">
                                                        Order Details: #<?php echo $order['id']; ?>
                                                    </h5>
                                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close" data-dismiss="modal" style="background: transparent; border: none; color: white; font-size: 20px;">
                                                        <i class="fa fa-times"></i>
                                                    </button>
                                                </div>

                                                <div class="modal-body" style="padding: 30px; background-color: #F8F9FA;">
                                                    <div class="row">
                                                        
                                                        <!-- LEFT: Product Card -->
                                                        <div class="col-md-5 mb-4 mb-md-0">
                                                            <div class="card border-0 shadow-sm h-100">
                                                                <?php if(!empty($order['linked_product_image'])): ?>
                                                                    <img src="<?php echo ROOT_URL . 'content/assets/images/user_by/' . htmlspecialchars($order['linked_product_image']); ?>" 
                                                                         class="card-img-top" style="max-height: 250px; object-fit: cover;" alt="Product Image">
                                                                <?php else: ?>
                                                                    <div class="bg-secondary text-white d-flex align-items-center justify-content-center" style="height: 200px;">
                                                                        <i class="fa fa-image fa-2x"></i>&nbsp; No Image
                                                                    </div>
                                                                <?php endif; ?>
                                                                
                                                                <div class="card-body text-center">
                                                                    <h5 style="color: #1A237E; font-weight: 700;">
                                                                        <?php echo htmlspecialchars($order['linked_product_name'] ?? 'Product ID: ' . $order['product_id']); ?>
                                                                    </h5>
                                                                    <?php if(!empty($order['linked_category_name'])): ?>
                                                                        <p style="font-size: 13px; color: #888; margin-bottom: 6px;">
                                                                            <i class="fa fa-tag"></i> <?php echo htmlspecialchars($order['linked_category_name']); ?>
                                                                        </p>
                                                                    <?php endif; ?>
                                                                    <?php if(!empty($order['linked_product_price'])): ?>
                                                                        <p style="font-size: 14px; color: #444; margin-bottom: 6px;">
                                                                            <strong>Unit Price:</strong> $<?php echo number_format($order['linked_product_price'], 2); ?>
                                                                        </p>
                                                                    <?php endif; ?>
                                                                    <p class="text-danger" style="font-weight: 600; font-size: 18px; margin-bottom: 0;">
                                                                        Qty: <?php echo htmlspecialchars($order['product_qty'] ?? 'N/A'); ?>
                                                                        <?php if(!empty($order['linked_unit_name'])): ?>
                                                                            <small style="font-size: 13px;">(<?php echo htmlspecialchars($order['linked_unit_name']); ?>)</small>
                                                                        <?php endif; ?>
                                                                    </p>
                                                                    <?php if(!empty($order['linked_product_description'])): ?>
                                                                        <p style="font-size: 13px; color: #666; margin-top: 10px; text-align: left;">
                                                                            <?php echo nl2br(htmlspecialchars($order['linked_product_description'])); ?>
                                                                        </p>
                                                                    <?php endif; ?>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <!-- RIGHT: Customer & Order Info -->
                                                        <div class="col-md-7">

                                                            <h6 style="color: #C62828; font-weight: 700; border-bottom: 1px solid #ddd; padding-bottom: 8px; margin-bottom: 15px;">
                                                                <i class="fa fa-user"></i> Customer Information
                                                            </h6>
                                                            
                                                            <p style="margin-bottom: 8px;">
                                                                <strong>Name:</strong> <?php echo htmlspecialchars($order['name'] ?? 'N/A'); ?>
                                                            </p>
                                                            <?php if(!empty($order['company'])): ?>
                                                                <p style="margin-bottom: 8px;">
                                                                    <strong>Company:</strong> <?php echo htmlspecialchars($order['company']); ?>
                                                                </p>
                                                            <?php endif; ?>
                                                            <p style="margin-bottom: 8px;">
                                                                <strong>Email:</strong> <?php echo htmlspecialchars($order['email'] ?? 'N/A'); ?>
                                                            </p>
                                                            <p style="margin-bottom: 8px;">
                                                                <strong>Phone:</strong> <?php echo htmlspecialchars($order['phone'] ?? 'N/A'); ?>
                                                            </p>
                                                            <?php if(!empty($order['linked_city_name'])): ?>
                                                                <p style="margin-bottom: 8px;">
                                                                    <strong>City:</strong> <?php echo htmlspecialchars($order['linked_city_name']); ?>
                                                                </p>
                                                            <?php endif; ?>

                                                            <h6 style="color: #C62828; font-weight: 700; border-bottom: 1px solid #ddd; padding-bottom: 8px; margin-top: 25px; margin-bottom: 15px;">
                                                                <i class="fa fa-file-text-o"></i> Order Notes
                                                            </h6>
                                                            
                                                            <?php if(!empty($order['object'])): ?>
                                                                <p style="margin-bottom: 8px;">
                                                                    <strong>Subject:</strong> <?php echo htmlspecialchars($order['object']); ?>
                                                                </p>
                                                            <?php endif; ?>

                                                            <div style="background-color: white; padding: 15px; border-radius: 5px; border: 1px solid #eee; font-size: 14px; color: #444;">
                                                                <?php echo nl2br(htmlspecialchars($order['message'] ?? 'No additional message provided.')); ?>
                                                            </div>

                                                            <!-- Order Status Badge -->
                                                            <div style="margin-top: 20px;">
                                                                <strong>Status:</strong>&nbsp;
                                                                <?php if(isset($order['status']) && $order['status'] == 1): ?>
                                                                    <span class="badge" style="background-color: #2e7d32; color: white; padding: 5px 12px; border-radius: 20px;">Confirmed</span>
                                                                <?php else: ?>
                                                                    <span class="badge" style="background-color: #f57f17; color: white; padding: 5px 12px; border-radius: 20px;">Pending</span>
                                                                <?php endif; ?>
                                                            </div>

                                                        </div>

                                                    </div>
                                                </div>
                                                
                                                <div class="modal-footer" style="border-top: none; padding: 15px 30px; background-color: #F8F9FA;">
                                                    <button type="button" class="btn text-white px-4" style="background-color: #1A237E; border-radius: 30px;" data-bs-dismiss="modal" data-dismiss="modal">
                                                        Close
                                                    </button>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                    <!-- END MODAL -->

                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" class="text-center" style="padding: 60px; color: #666666;">
                                        <i class="fa fa-inbox mb-3" style="font-size: 40px; color: #ccc;"></i><br>
                                        <span style="font-size: 18px;">No orders found in the database yet.</span>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>

                    </table>
                </div>
            </div>
        </div>
    </div>
</div>