<?= $this->extend('layout/supervisor_nav') ?>

<?= $this->section('stylePattern') ?>
    <link rel="stylesheet" href="<?= base_url('assets/style/shared/pageTitle.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/style/supervisor/undergraduateDetails.css') ?>">
<?= $this->endSection() ?>

<?= $this->section('scriptPattern') ?>

    <script src="https://unpkg.com/pdfobject"></script>
    <script>PDFObject.embed("<?= base_url('assets/pdf/test.pdf') ?>", "#my-pdf");</script>
    <script src="<?= base_url('assets/script/supervisor/undergraduateDetail.js'); ?>" defer></script>
<?= $this->endSection() ?>

<?= $this->section('main') ?>

    <div class="top container">
        <div class="stu-top">
            <p class="stu-name">Student ABC</p>
            <div class="option-btn button">
                <button class="btn btn-danger reject_btn" data-toggle="modal" data-target="#rejectModal">Reject</button>
                <button class="btn btn-success">Accept</button>
            </div>
        </div>
        <div class="stu-info">
            <div class="info-top">
                <p><b>Program: </b><span class="capsule">BIS</span></p>
                <p><b>Matric Number: </b><span class="capsule">AI220123</span></p>
            </div>
            <div class="info-bottom">
                <p><b>Email: </b><span>ai220123@student.uthm.edu.my</span></p>
                <p><b>Phone: </b><span>011112345678</span></p>
                <p><b>Proposed Title: </b><span>Development of multi authentication on e-commerce system</span></p>
                <p><b>Description:</b></p>
                <p class="des-content"><span>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Accusamus, aliquid assumenda dolorem esse id impedit maxime praesentium. Accusantium asperiores atque dolor dolore eum nulla, perspiciatis, quidem ratione rerum sit veritatis.</span><span>Blanditiis, distinctio doloremque et eum id iusto molestiae nihil nobis odit provident, quaerat quam sed sit suscipit, temporibus velit vitae voluptates voluptatibus? Assumenda dolorem eaque magni maiores minima nemo soluta.</span><span>A adipisci beatae delectus ipsum perferendis perspiciatis quos repudiandae voluptate? A accusamus architecto aspernatur atque dicta distinctio dolore error expedita ipsum, libero minima, minus qui quia similique unde. Aspernatur, error.</span></p>

                <div id="my-pdf" style="height: 1000px"></div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="rejectModal" role="dialog">
        <div class="modal-dialog">
            <!-- Modal content-->
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Reject this application</h4>
                </div>
                <form action="#" method="post">
                    <!--enable csrf-->
                    <input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
                    <div class="modal-body">
                        <p>Please write the rejection reason.</p>
                        <textarea name="rejectReason" id="rejectReason" cols="30" rows="5" class="form-control"></textarea>
                    </div>
                    <div class="modal-footer">
                        <input type="submit" class="btn btn-primary" value="Submit">
                    </div>
                </form>


            </div>
        </div>
    </div>
<?= $this->endSection() ?>