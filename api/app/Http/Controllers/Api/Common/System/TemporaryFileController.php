<?php

namespace App\Http\Controllers\Api\Common\System;


use App\Models\TemporaryFile;
use Illuminate\Http\UploadedFile;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Common\System\Temporary\File\UploadRequest;
use App\Services\Api\System\Temporary\FileService;
use App\Traits\Http\ApiResponseTrait;
use Illuminate\Http\JsonResponse;

class TemporaryFileController extends Controller
{
    use ApiResponseTrait;

    public function __construct(
        private readonly FileService $fileService
    ) {}

    /**
     * Upload files.
     *
     * @param \App\Http\Requests\Api\Common\System\Temporary\File\UploadRequest $request
     *
     * @return \Illuminate\Http\JsonResponse
     * @throws \Throwable
     */
    public function upload(UploadRequest $request): JsonResponse
    {
        $validated = $request->safe()->collect();

        // Upload file
        $temporaryFile = $this->fileService->upload($validated);

        return $this->okResponse(['temporary_file_id' => $temporaryFile->id]);
    }

    public function saveUploadedFile(UploadedFile $file): TemporaryFile
    {
        $temporaryFile = TemporaryFile::create();
        $temporaryFile->addMedia($file)
                      //->preservingOriginal() //保留原始檔案
                      ->toMediaCollection('temporary');

        return $temporaryFile;
    }
}
