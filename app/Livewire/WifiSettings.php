<?php

namespace App\Livewire;

use App\Models\Device;
use Livewire\Component;

class WifiSettings extends Component
{
    public bool $expanded = false;
    public string $selectedSsid = '';
    public string $customSsid = '';
    public string $password = '';
    public bool $showPassword = false;
    public ?string $feedbackMessage = null;

    public function togglePanel(): void
    {
        $this->expanded = ! $this->expanded;
        $this->feedbackMessage = null;
    }

    public function queueWifiSwitch(): void
    {
        $device = Device::first();
        if (! $device) {
            return;
        }

        $targetSsid = $this->selectedSsid === '__custom__'
            ? trim($this->customSsid)
            : trim($this->selectedSsid);

        $this->resetValidation();

        if ($targetSsid === '' || strlen($targetSsid) > 32) {
            $this->addError('ssid', 'Select a network or enter a valid 2.4 GHz Wi-Fi name (1–32 characters).');
            return;
        }

        $isOpenNetwork = false;
        foreach ($device->wifi_scan_results ?? [] as $network) {
            if (($network['ssid'] ?? '') === $targetSsid) {
                $isOpenNetwork = (bool) ($network['open'] ?? false);
                break;
            }
        }

        if (! $isOpenNetwork && $this->password !== '' && strlen($this->password) < 8) {
            $this->addError('password', 'Wi-Fi password must be at least 8 characters (or leave blank for open networks).');
            return;
        }

        if (strlen($this->password) > 63) {
            $this->addError('password', 'Wi-Fi password cannot exceed 63 characters.');
            return;
        }

        $device->pending_wifi_ssid = $targetSsid;
        $device->pending_wifi_password = $this->password;
        $device->wifi_update_status = 'pending';
        $device->save();

        $this->password = '';
        $this->feedbackMessage = "Queued switch to \"{$targetSsid}\". The ESP32 will try connecting on its next sync.";
    }

    public function cancelPendingSwitch(): void
    {
        $device = Device::first();
        if (! $device) {
            return;
        }

        $device->pending_wifi_ssid = null;
        $device->pending_wifi_password = null;
        $device->wifi_update_status = 'idle';
        $device->save();

        $this->feedbackMessage = 'Pending Wi-Fi switch canceled.';
    }

    public function render()
    {
        $device = Device::first();
        $networks = is_array($device?->wifi_scan_results) ? $device->wifi_scan_results : [];

        return view('livewire.wifi-settings', [
            'device'   => $device,
            'networks' => $networks,
        ]);
    }
}
