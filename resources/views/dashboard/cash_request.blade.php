<!DOCTYPE html>
<html lang="en">

<head>
  <style>
    .form-container {
      border: 1px solid #ccc;
      padding: 2rem;
      max-width: 800px;
      width: 90%;
      background: #fff;
      margin: 2rem auto;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
      border-radius: 10px;
    }

    .header {
      text-align: center;
      margin-bottom: 1rem;
    }

    h1,
    h2 {
      text-align: center;
      margin: 0;
    }

    .form-table {
      width: 100%;
      border-collapse: collapse;
    }

    .form-table td {
      border: 1px solid #ddd;
      padding: 0.75rem;
      vertical-align: top;
    }

    input[type="text"],
    textarea,
    input[type="file"] {
      width: 100%;
      font-size: 1rem;
      padding: 0.6rem;
      border: 1px solid #888;
      border-radius: 5px;
      box-sizing: border-box;
    }

    textarea {
      resize: vertical;
      min-height: 150px;
    }

    /* Attractive submit button */
    .submit-btn {
      display: inline-block;
      width: 100%;
      padding: 14px 18px;
      font-size: 16px;
      font-weight: 600;
      letter-spacing: 0.5px;
      color: #fff;
      background: linear-gradient(135deg, #0d6efd, #084298);
      border: none;
      border-radius: 8px;
      cursor: pointer;
      transition: all 0.3s ease;
      box-shadow: 0 4px 10px rgba(13, 110, 253, 0.25);
    }

    .submit-btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 14px rgba(13, 110, 253, 0.35);
      background: linear-gradient(135deg, #0b5ed7, #06357a);
    }

    .submit-btn:active {
      transform: translateY(0);
      box-shadow: 0 3px 8px rgba(13, 110, 253, 0.2);
    }

    .submit-row {
      padding-top: 12px;
      border: none !important;
    }

    .footer-text {
      text-align: center;
      margin-top: 1rem;
      color: #666;
      font-size: 0.9rem;
    }

    @media (max-width: 768px) {
      .form-table td {
        display: block;
        width: 100%;
        border: none;
      }

      .form-table tr {
        display: block;
        margin-bottom: 1rem;
        border-bottom: 1px solid #ddd;
      }
    }
  </style>
</head>

@extends('layouts.app')

@section('content')

<section class="cards">
  <div class="form-container">
    <div class="header">
      <img src="{{ asset('images/logo.jpg') }}" alt="FABEC Logo" class="logo"><br>
      <h1>PETTY CASH REQUEST FORM</h1><br>
      <small>FIL.IMS.SOP.FIN.PCRF</small>
    </div>

    <form action="" method="post" enctype="multipart/form-data">
      <table class="form-table">
        <tr>
          <td>
            <strong>REQUESTER NAME</strong><br>
            <input type="text" name="request_name" placeholder="Enter requester name" required>
          </td>
          <td>
            <strong>DATE</strong><br>
            <input type="text" name="date" placeholder="YYYY-MM-DD" required>
          </td>
        </tr>

        <tr>
          <td>
            <strong>DEPARTMENT/PROJECT NAME</strong><br>
            <input type="text" name="department_name" placeholder="Enter department or project" required>
          </td>
          <td>
            <strong>SITE/STATION</strong><br>
            <input type="text" name="site" placeholder="Enter site or station" required>
          </td>
        </tr>

        <tr>
          <td>
            <strong>SERVICE CATEGORY</strong><br>
            <input type="text" name="service_category" placeholder="Enter service category" required>
          </td>
          <td>
            <strong>MODE OF PAYMENT</strong><br>
            <input type="text" name="mode_of_payment" placeholder="Mode of payment">
          </td>
        </tr>

        <tr>
          <td>
            <strong>PHONE NO</strong><br>
            <input type="text" name="phone_no" placeholder="Enter phone number" required>
          </td>
          <td>
            <strong>BANK ACCOUNT NUMBER</strong><br>
            <input type="text" name="bank_no" placeholder="Enter bank accont number" required>
          </td>
        </tr>
        

        <tr>
          <td colspan="2">
            <strong>BRIEF DESCRIPTION OF THE REQUEST</strong><br>
            <textarea name="description" placeholder="Describe the request..." required></textarea>
          </td>
        </tr>

        <tr>
          <td>
            <label><strong>Attach Preformer 01</strong></label><br>
            <input type="file" name="uploadfile1">
          </td>
          <td>
            <label><strong>Attach Preformer 02</strong></label><br>
            <input type="file" name="uploadfile2">
          </td>
        </tr>

        <tr>
          <td colspan="2">
            <strong>AMOUNT</strong><br>
            <input type="text" name="total_amount" placeholder="Enter amount" required>
          </td>
        </tr>

        <tr>
          <td colspan="2">
            <strong>AMOUNT IN WORDS</strong><br>
            <input type="text" name="words_amount" placeholder="Enter amount in words" required>
          </td>
        </tr>

        <tr>
          <td colspan="2" class="submit-row">
            <button type="submit" name="submit" class="submit-btn">
              Submit Petty Cash Request
            </button>
          </td>
        </tr>
      </table>

      <div class="footer-text">
        <em>Revision status: 03 | Effective date: September 2022 | Page 1 of 1</em>
      </div>
    </form>
  </div>
</section>

@endsection