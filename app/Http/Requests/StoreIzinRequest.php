<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class StoreIzinRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return Auth::check(); // Hanya user yang login yang bisa mengajukan izin
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'jenis_izin' => 'required|string|in:Cuti Tahunan,Cuti Sakit,Cuti karena Alasan Penting,Cuti Melahirkan',
            'start_date' => 'required|date|after_or_equal:today',
            // 'jumlah_hari_select' adalah nama input di blade, tapi kita akan pakai 'jumlah_hari' di backend
            'jumlah_hari_select' => 'required_if:jenis_izin,Cuti Tahunan,Cuti Sakit|nullable|integer|min:1|max:2',
            'alasan' => 'required|string|min:10|max:500',
            'alamat_cuti' => 'nullable|string|max:255',
            // 'attachment_file' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048', // Jika ada lampiran
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'jenis_izin.required' => 'Jenis izin wajib dipilih.',
            'jenis_izin.in' => 'Jenis izin yang dipilih tidak valid.',
            'start_date.required' => 'Tanggal mulai izin wajib diisi.',
            'start_date.date' => 'Format tanggal mulai izin tidak valid.',
            'start_date.after_or_equal' => 'Tanggal mulai izin tidak boleh kurang dari hari ini.',
            'jumlah_hari_select.required_if' => 'Jumlah hari wajib diisi untuk jenis cuti ini.',
            'jumlah_hari_select.integer' => 'Jumlah hari harus berupa angka.',
            'jumlah_hari_select.min' => 'Jumlah hari minimal 1.',
            'jumlah_hari_select.max' => 'Jumlah hari maksimal 2.',
            'alasan.required' => 'Alasan izin wajib diisi.',
            'alasan.min' => 'Alasan izin minimal 10 karakter.',
            'alasan.max' => 'Alasan izin maksimal 500 karakter.',
            'alamat_cuti.max' => 'Alamat cuti maksimal 255 karakter.',
            'bukti_terlampir' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:2048', // Opsional, file, maksimal 2MB
        ];
    }
}
