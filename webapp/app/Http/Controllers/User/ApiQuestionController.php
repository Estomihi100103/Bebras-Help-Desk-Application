<?php

namespace App\Http\Controllers\User;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Controller;
use App\Http\Resources\ApiQuestionResource;
use App\Models\Answer;
use App\Models\Question;
use App\Models\ReportAnswer;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Illuminate\Database\QueryException;


class ApiQuestionController extends Controller
{
  // public function index()
  // {
  //   $questions = Question::all();
  //   return response()->json([
  //     'questions' => $questions,
  //     'links' => $questions->getLinks(),
  //   ]);
  // }

  public function index(): JsonResponse
  {
    $questions = Question::all();
    $formattedQuestions = $questions->map(function ($questions) {
      return [
        'question' => $questions,
        'links' => $questions->getLinks(),
      ];
    });
    return response()->json([
      'questions' => $formattedQuestions,
    ]);
  }

  public function search($id): JsonResponse
  {
    $questions = Question::findOrFail($id);
    return response()->json([
      'product' => $questions,
      'links' => $questions->getLinks(),
    ]);
  }

  public function getReportedAnswer(): JsonResponse
  {
    try {
      $reportAnswers = ReportAnswer::all();
      $formattedReportAnswers = $reportAnswers->map(function ($reportAnswers) {
        return [
          'reportAnswers' => $reportAnswers,
          'links' => $reportAnswers->getLinks(),
        ];
      });
      return response()->json([
        'reportAnswers' => $formattedReportAnswers,
        'message' => 'Berhasil'
      ]);
    } catch (QueryException $e) {
      $error = [
        'error' => $e->getMessage(),
        'error_message' => 'Bad Request'
      ];
      return response()->json($error, Response::HTTP_INTERNAL_SERVER_ERROR);
    }
  }


  public function searchReportAnswers($id): JsonResponse
  {
    try {
      $reportAnswers = ReportAnswer::findOrFail($id);
      $formattedReportAnswers = [
        'reportAnswers' => $reportAnswers,
        'links' => $reportAnswers->getLinks(),
        'message' => 'Berhasil'
      ];
      return response()->json($formattedReportAnswers, Response::HTTP_OK);
    } catch (QueryException $e) {
      $error = [
        'error' => $e->getMessage(),
        'error_message' => 'Bad Request'
      ];
      return response()->json($error, Response::HTTP_INTERNAL_SERVER_ERROR);
    }
  }


  public function deleteReportAnswers($id): JsonResponse
  {
    try {
      ReportAnswer::where('id', $id)->delete();
      return response()->json([
        'info' => 'Laporan telah dihapus'
      ]);
    } catch (QueryException $e) {
      $error = [
        'error' => $e->getMessage(),
        'error_message' => 'Bad Request'
      ];
      return response()->json($error, Response::HTTP_INTERNAL_SERVER_ERROR);
    }
  }



  public function getUsers(): JsonResponse
  {
    try {
      $users = User::all();
      $formattedUsers = $users->map(function ($users) {
        return [
          'users' => $users,
          'links' => $users->getLinks(),
        ];
      });
      return response()->json([
        'users' => $formattedUsers,
        'message' => 'Berhasil'
      ]);
    } catch (QueryException $e) {
      $error = [
        'error' => $e->getMessage(),
        'error_message' => 'Bad Request'
      ];
      return response()->json($error, Response::HTTP_INTERNAL_SERVER_ERROR);
    }
  }


  public function searchUsers($id): JsonResponse
  {
    try {
      $users = User::findOrFail($id);
      $formattedUsers = [
        'users' => $users,
        'links' => $users->getLinks(),
        'message' => 'Berhasil'
      ];
      return response()->json($formattedUsers, Response::HTTP_OK);
    } catch (QueryException $e) {
      $error = [
        'error' => $e->getMessage(),
        'error_message' => 'Bad Request'
      ];
      return response()->json($error, Response::HTTP_INTERNAL_SERVER_ERROR);
    }
  }

  public function deleteUsers($id): JsonResponse
  {

    try {
      User::where('id', $id)->delete();
      return response()->json([
        'info' => 'User telah dihapus'
      ]);
    } catch (QueryException $e) {
      $error = [
        'error' => $e->getMessage(),
        'error_message' => 'Bad Request'
      ];
      return response()->json($error, Response::HTTP_INTERNAL_SERVER_ERROR);
    }
  }



  public function getAnswers(): JsonResponse
  {
    try {
      $answer = Answer::all();
      $formatedanswers = $answer->map(function ($answer) {
        return [
          'answers' => $answer,
          'links' => $answer->getLinks(),
        ];
      });



      return response()->json([
        'answers' => $formatedanswers,
        'message' => 'Berhasil'

      ]);
    } catch (QueryException $e) {
      $error = [
        'error' => $e->getMessage(),
        'error_message' => 'Bad Request'
      ];
      return response()->json($error, Response::HTTP_INTERNAL_SERVER_ERROR);
    }
  }

  public function searchAnswers($id): JsonResponse
  {

    // Get answer by id
    try {
      $answer = Answer::findOrFail($id);
      $formatedanswer = [
        'answer' => $answer,
        'links' => $answer->getLinks(),
        'message' => 'Berhasil'
      ];
      return response()->json($formatedanswer, Response::HTTP_OK);
    } catch (QueryException $e) {
      $error = [
        'error' => $e->getMessage(),
        'error_message' => 'Bad Request'
      ];
      return response()->json($error, Response::HTTP_INTERNAL_SERVER_ERROR);
    }
  }

  public function deleteAnswers($id): JsonResponse
  {
    try {
      Answer::where('id', $id)->delete();
      return response()->json([
        'info' => 'Jawaban telah dihapus'

      ]);
    } catch (QueryException $e) {
      $error = [
        'error' => $e->getMessage(),
        'error_message' => 'Bad Request'
      ];
      return response()->json($error, Response::HTTP_INTERNAL_SERVER_ERROR);
    }
  }
}