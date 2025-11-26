<?php
namespace App\Modules\HCM\Recruitment\Controllers;

use App\Core\Controller;
use App\Modules\HCM\Recruitment\Models\RecruitmentModel;
use App\Core\Response;

class HCM_RecruitmentController extends Controller {
    private $recruitmentModel;

    public function __construct() {
        $this->recruitmentModel = new RecruitmentModel();
    }

    public function createApplicant() {
        $data = json_decode(file_get_contents('php://input'), true);
        if ($this->recruitmentModel->createApplicant($data['name'], $data['position'])) {
            Response::json(true, "Applicant created successfully");
        } else {
            Response::json(false, "Failed to create applicant", null, 500);
        }
    }

    public function applicants() {
        $applicants = $this->recruitmentModel->getApplicants();
        Response::json(true, "Applicants", $applicants);
    }

    public function status() {
        $data = json_decode(file_get_contents('php://input'), true);
        if ($this->recruitmentModel->updateApplicantStatus($data['applicant_id'], $data['status'])) {
            Response::json(true, "Applicant status updated successfully");
        } else {
            Response::json(false, "Failed to update applicant status", null, 500);
        }
    }
}
?>