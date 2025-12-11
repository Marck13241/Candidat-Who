<?php

namespace App\Services;

use App\Models\Notification;
use App\Models\User;
use App\Models\Admin;

class NotificationService
{
    /**
     * Create a notification for a user.
     */
    public function createForUser(User $user, string $type, string $title, string $message, array $data = [])
    {
        return Notification::create([
            'user_id' => $user->id,
            'type' => $type,
            'title' => $title,
            'message' => $message,
            'data' => $data,
        ]);
    }

    /**
     * Create a notification for an admin.
     */
    public function createForAdmin(Admin $admin, string $type, string $title, string $message, array $data = [])
    {
        return Notification::create([
            'admin_id' => $admin->id,
            'type' => $type,
            'title' => $title,
            'message' => $message,
            'data' => $data,
        ]);
    }

    /**
     * Create a system notification for all users.
     */
    public function createSystemNotification(string $type, string $title, string $message, array $data = [])
    {
        return Notification::create([
            'type' => $type,
            'title' => $title,
            'message' => $message,
            'data' => $data,
        ]);
    }

    /**
     * Create a notification for user verification approval.
     */
    public function notifyUserVerificationApproved(User $user)
    {
        return $this->createForUser(
            $user,
            'verification',
            'Account Verified',
            'Your account has been successfully verified and approved.',
            ['action' => 'verification_approved']
        );
    }

    /**
     * Create a notification for user verification rejection.
     */
    public function notifyUserVerificationRejected(User $user, string $reason = '')
    {
        return $this->createForUser(
            $user,
            'verification',
            'Account Verification Rejected',
            'Your account verification has been rejected.' . ($reason ? ' Reason: ' . $reason : ''),
            ['action' => 'verification_rejected', 'reason' => $reason]
        );
    }

    /**
     * Create a notification for admin verification approval.
     */
    public function notifyAdminVerificationApproved(Admin $admin)
    {
        return $this->createForAdmin(
            $admin,
            'verification',
            'Admin Account Verified',
            'Your admin account has been successfully verified and approved.',
            ['action' => 'admin_verification_approved']
        );
    }

    /**
     * Create a notification for admin verification rejection.
     */
    public function notifyAdminVerificationRejected(Admin $admin, string $reason = '')
    {
        return $this->createForAdmin(
            $admin,
            'verification',
            'Admin Account Verification Rejected',
            'Your admin account verification has been rejected.' . ($reason ? ' Reason: ' . $reason : ''),
            ['action' => 'admin_verification_rejected', 'reason' => $reason]
        );
    }

    /**
     * Create a notification for feedback submission.
     */
    public function notifyFeedbackSubmitted(User $user, $feedback)
    {
        return $this->createForUser(
            $user,
            'feedback',
            'Feedback Submitted',
            'Your feedback has been successfully submitted and is being reviewed.',
            ['feedback_id' => $feedback->id, 'action' => 'feedback_submitted']
        );
    }

    /**
     * Create a notification for feedback verification.
     */
    public function notifyFeedbackVerified($feedback, Admin $admin)
    {
        // Notify the user who submitted the feedback
        if ($feedback->user) {
            $this->createForUser(
                $feedback->user,
                'feedback',
                'Feedback Verified',
                'Your feedback has been verified by an administrator.',
                ['feedback_id' => $feedback->id, 'action' => 'feedback_verified']
            );
        }

        // Notify the admin about their action
        return $this->createForAdmin(
            $admin,
            'feedback',
            'Feedback Action Completed',
            'You have successfully verified a feedback submission.',
            ['feedback_id' => $feedback->id, 'action' => 'feedback_admin_action']
        );
    }

    /**
     * Create a notification for credential proof approval.
     */
    public function notifyCredentialProofApproved($credentialProof, Admin $admin)
    {
        // Notify the user who submitted the credential proof
        if ($credentialProof->user) {
            $this->createForUser(
                $credentialProof->user,
                'credential',
                'Credential Proof Approved',
                'Your credential proof has been approved.',
                ['credential_proof_id' => $credentialProof->id, 'action' => 'credential_approved']
            );
        }

        // Notify the admin about their action
        return $this->createForAdmin(
            $admin,
            'credential',
            'Credential Proof Action Completed',
            'You have successfully approved a credential proof submission.',
            ['credential_proof_id' => $credentialProof->id, 'action' => 'credential_admin_action']
        );
    }

    /**
     * Create a notification for credential proof rejection.
     */
    public function notifyCredentialProofRejected($credentialProof, Admin $admin, string $reason = '')
    {
        // Notify the user who submitted the credential proof
        if ($credentialProof->user) {
            $this->createForUser(
                $credentialProof->user,
                'credential',
                'Credential Proof Rejected',
                'Your credential proof has been rejected.' . ($reason ? ' Reason: ' . $reason : ''),
                ['credential_proof_id' => $credentialProof->id, 'action' => 'credential_rejected', 'reason' => $reason]
            );
        }

        // Notify the admin about their action
        return $this->createForAdmin(
            $admin,
            'credential',
            'Credential Proof Action Completed',
            'You have rejected a credential proof submission.',
            ['credential_proof_id' => $credentialProof->id, 'action' => 'credential_admin_action']
        );
    }

    /**
     * Create a notification for new user registration.
     */
    public function notifyNewUserRegistration(User $user)
    {
        return $this->createForUser(
            $user,
            'registration',
            'Welcome to the Platform',
            'Thank you for registering! Your account is pending verification.',
            ['action' => 'welcome_registration']
        );
    }

    /**
     * Create a notification for new admin registration.
     */
    public function notifyNewAdminRegistration(Admin $admin)
    {
        return $this->createForAdmin(
            $admin,
            'registration',
            'Welcome to Admin Panel',
            'Thank you for registering as an admin! Your account is pending verification.',
            ['action' => 'admin_welcome_registration']
        );
    }

    /**
     * Create a notification for profile update.
     */
    public function notifyProfileUpdated($user, string $userType = 'user')
    {
        if ($userType === 'admin') {
            return $this->createForAdmin(
                $user,
                'profile',
                'Profile Updated',
                'Your profile has been successfully updated.',
                ['action' => 'profile_updated']
            );
        } else {
            return $this->createForUser(
                $user,
                'profile',
                'Profile Updated',
                'Your profile has been successfully updated.',
                ['action' => 'profile_updated']
            );
        }
    }

    /**
     * Create a notification for system maintenance.
     */
    public function notifySystemMaintenance(string $message, string $scheduledTime = null)
    {
        $data = ['action' => 'system_maintenance'];
        if ($scheduledTime) {
            $data['scheduled_time'] = $scheduledTime;
        }

        return $this->createSystemNotification(
            'system',
            'System Maintenance',
            $message,
            $data
        );
    }

    /**
     * Create a notification for system updates.
     */
    public function notifySystemUpdate(string $message, string $version = null)
    {
        $data = ['action' => 'system_update'];
        if ($version) {
            $data['version'] = $version;
        }

        return $this->createSystemNotification(
            'system',
            'System Update',
            $message,
            $data
        );
    }

    /**
     * Notify all admins about a new user registration pending verification.
     */
    public function notifyAdminsAboutNewRegistration(User $user)
    {
        $admins = \App\Models\Admin::all();

        foreach ($admins as $admin) {
            $this->createForAdmin(
                $admin,
                'registration',
                'New User Registration Pending Verification',
                "User {$user->name} (ID: {$user->id}) has registered and awaits approval.",
                [
                    'user_id' => $user->id,
                    'action' => 'verify_user',
                    'link' => route('admin.verifications.user.show', $user->id)
                ]
            );
        }
    }

    public function notifyAdminsAboutNewFeedback($feedback)
    {
        $admins = \App\Models\Admin::all();

        $type = $feedback->feedbackable_type ? 'candidate/official' : 'system/general';
        $message = $feedback->feedbackable_type
            ? "New feedback submitted for a {$type}."
            : "New {$type} feedback received.";

        foreach ($admins as $admin) {
            $this->createForAdmin(
                $admin,
                'feedback',
                'New Feedback Submitted',
                $message,
                [
                    'feedback_id' => $feedback->id,
                    'action' => 'review_feedback',
                    'type' => $type,
                    'link' => $feedback->feedbackable_type
                        ? route('admin.feedback.show', $feedback->id)
                        : route('admin.general-feedback.show', $feedback->id)
                ]
            );
        }
    }

    /**
     * Notify super admins about a new admin registration pending verification.
     */
    public function notifySuperAdminsAboutNewAdminRegistration(Admin $admin)
    {
        $superAdmins = \App\Models\Admin::where('is_super_admin', true)->get();

        foreach ($superAdmins as $superAdmin) {
            $this->createForAdmin(
                $superAdmin,
                'registration',
                'New Admin Registration Pending Verification',
                "Admin {$admin->name} (ID: {$admin->id}) has registered and awaits verification.",
                [
                    'admin_id' => $admin->id,
                    'action' => 'verify_admin',
                    'link' => route('admin.verifications.admin.show', $admin->id)
                ]
            );
        }
    }
}
