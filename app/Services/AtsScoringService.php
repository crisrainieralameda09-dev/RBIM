<?php

namespace App\Services;

class AtsScoringService
{
    public function score(array $formData): array
    {
        $education = $this->scoreEducation($formData['education_level'] ?? '');
        $skills = $this->scoreSkills($formData['skills'] ?? []);
        $experience = $this->scoreExperience($formData);
        $documents = $this->scoreDocuments($formData);
        $eligibility = $this->scoreEligibility($formData);

        $total = round(
            ($education * 0.25) + ($skills * 0.20) + ($experience * 0.15) +
            ($documents * 0.20) + ($eligibility * 0.20),
            2
        );

        $recommendation = match (true) {
            $total >= 85 => 'Highly Qualified',
            $total >= 70 => 'Qualified',
            $total >= 55 => 'Conditionally Qualified',
            default => 'Needs Review',
        };

        return [
            'ats_score' => $total,
            'ats_recommendation' => $recommendation,
            'ats_breakdown' => [
                'education' => ['score' => $education, 'weight' => '25%'],
                'skills' => ['score' => $skills, 'weight' => '20%'],
                'experience' => ['score' => $experience, 'weight' => '15%'],
                'documents' => ['score' => $documents, 'weight' => '20%'],
                'eligibility' => ['score' => $eligibility, 'weight' => '20%'],
            ],
        ];
    }

    private function scoreEducation(string $level): float
    {
        return match (strtolower($level)) {
            'postgraduate' => 100,
            'college graduate' => 90,
            'vocational / technical course' => 85,
            'college level' => 70,
            'senior high school graduate' => 65,
            'high school graduate' => 60,
            'high school level' => 45,
            'elementary graduate' => 40,
            'elementary level' => 30,
            default => 20,
        };
    }

    private function scoreSkills(array $skills): float
    {
        $count = count(array_filter($skills));

        return min(100, 35 + ($count * 13));
    }

    private function scoreExperience(array $formData): float
    {
        $score = 30;
        $work = strlen(trim($formData['work_experience'] ?? ''));
        $certs = strlen(trim($formData['certifications_trainings'] ?? ''));

        if ($work > 200) {
            $score += 35;
        } elseif ($work > 50) {
            $score += 20;
        }

        if ($certs > 100) {
            $score += 25;
        } elseif ($certs > 0) {
            $score += 15;
        }

        if (! empty($formData['school_name']) && ! empty($formData['year_graduated'])) {
            $score += 10;
        }

        return min(100, $score);
    }

    private function scoreDocuments(array $formData): float
    {
        $required = [
            'birth_certificate' => ! empty($formData['birth_certificate']),
            'valid_id' => ! empty($formData['valid_id']),
            'proof_of_residency' => ! empty($formData['proof_of_residency']),
            'photo_2x2' => ! empty($formData['photo_2x2']),
        ];

        $provided = count(array_filter($required));

        return ($provided / count($required)) * 100;
    }

    private function scoreEligibility(array $formData): float
    {
        $score = 40;

        if (($formData['is_first_time_jobseeker'] ?? false) === true || ($formData['is_first_time_jobseeker'] ?? '') === 'yes') {
            $score += 25;
        }

        if (! empty($formData['never_employed_certified'])) {
            $score += 15;
        }

        $age = (int) ($formData['age'] ?? 0);
        if ($age >= 18 && $age <= 30) {
            $score += 15;
        } elseif ($age >= 18 && $age <= 35) {
            $score += 8;
        }

        $residency = (int) ($formData['years_of_residency'] ?? 0);
        if ($residency >= 6) {
            $score += 5;
        }

        return min(100, $score);
    }
}
