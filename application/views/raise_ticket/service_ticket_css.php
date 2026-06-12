<!-- Scoped styles for the premium Raise Ticket redesign -->
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');


        /* // @maulik@20122024 ## raise ticket ajax pagination */
        .image-cell {
            display: flex;
            align-items: center;
            max-width:300px!important;
            overflow: scroll!important;
        }
        .dt-buttons {
            margin-left: 5px;
        }

        .btn-success {
            background-color: #5670F1 !important;
            border-color: transparent !important;
        }

        /* 1. Base Setup */
        .rating-wrapper {
            display: flex;
            flex-direction: row-reverse;
            justify-content: flex-end;
        }

        .rating-wrapper input {
            display: none;
        }

        .rating-wrapper label {
            width: 40px;
            height: 40px;
            background-image: url("data:image/svg+xml;charset=UTF-8,%3Csvg xmlns='http://www.w3.org/2000/svg' width='100' height='100' viewBox='0 0 100 100'%3E%3Cpath fill='%23ccc' d='M50 2.5l12.9 39.5h41.5L70.9 66.2 83.8 105.7 50 81.2l-33.8 24.5 12.9-39.5L2.6 42h41.5z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: center;
            background-size: 70%;
            transition: .3s;
            cursor: pointer;
        }

        /* 2. Persistent Selection (Stays gold if checked) */
        .rating-wrapper input:checked ~ label {
            background-image: url("data:image/svg+xml;charset=UTF-8,%3Csvg xmlns='http://www.w3.org/2000/svg' width='100' height='100' viewBox='0 0 100 100'%3E%3Cpath fill='%23ffc107' d='M50 2.5l12.9 39.5h41.5L70.9 66.2 83.8 105.7 50 81.2l-33.8 24.5 12.9-39.5L2.6 42h41.5z'/%3E%3C/svg%3E");
        }

        /* 3. Hover Effect - ONLY IF NOT READONLY */
        /* This prevents the "gold flash" on mouseover in view mode */
        .rating-wrapper:not(.readonly) label:hover,
        .rating-wrapper:not(.readonly) label:hover ~ label {
            background-image: url("data:image/svg+xml;charset=UTF-8,%3Csvg xmlns='http://www.w3.org/2000/svg' width='100' height='100' viewBox='0 0 100 100'%3E%3Cpath fill='%23ffc107' d='M50 2.5l12.9 39.5h41.5L70.9 66.2 83.8 105.7 50 81.2l-33.8 24.5 12.9-39.5L2.6 42h41.5z'/%3E%3C/svg%3E");
        }

        /* 4. View Mode (Readonly) Adjustments */
        .rating-wrapper.readonly label {
            cursor: default !important;
            pointer-events: none; /* This kills ALL mouse interactions (hover/click) */
        }
        /* @Nilesh@16042026##radio button design */
        /* Increase the scale of the radio button */
            .big-radio {
                width: 20px;
                height: 20px;
                cursor: pointer;
                vertical-align: middle;
                margin-top: 0px !important; /* Fix for Bootstrap alignment */
            }

            /* Adjust the label to align with the bigger button */
            .form-check-label {
                font-size: 1.1rem; /* Make text slightly bigger to match */
                cursor: pointer;
                display: flex;
                align-items: center;
            }

            /* Optional: Change color when selected (Bootstrap primary color) */
            .big-radio:checked {
                background-color: #007bff;
                border-color: #007bff;
            }
        /* @end@Nilesh */

        .support-ticket-system {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            color: #1f2937;
            margin-top: 20px;
        }

        .support-banner {
            background: linear-gradient(135deg, #1e60eb 0%, #0c42be 100%);
            padding: 40px 48px;
            color: #ffffff;
            position: relative;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-radius: 16px;
            margin-bottom: 24px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(30, 96, 235, 0.15);
        }

        .support-banner::before {
            content: '';
            position: absolute;
            width: 300px;
            height: 300px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 50%;
            top: -100px;
            right: -50px;
            pointer-events: none;
        }

        .support-banner-content {
            max-width: 70%;
            z-index: 1;
        }

        .support-banner-content h1 {
            font-size: 28px;
            font-weight: 700;
            margin: 0 0 10px 0;
            color: #ffffff;
            letter-spacing: -0.02em;
        }

        .support-banner-content p {
            font-size: 15px;
            color: rgba(255, 255, 255, 0.85);
            margin: 0;
            line-height: 1.6;
        }

        .support-banner-graphic-wrapper {
            z-index: 1;
            opacity: 0.2;
            color: #ffffff;
        }

        .support-banner-graphic {
            width: 96px;
            height: 96px;
        }

        .support-grid {
            display: grid;
            grid-template-columns: 2.3fr 1fr;
            gap: 24px;
            align-items: start;
        }

        @media (max-width: 991px) {
            .support-grid {
                grid-template-columns: 1fr;
            }
        }

        .support-card {
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02), 0 4px 12px rgba(0, 0, 0, 0.03);
            margin-bottom: 24px;
            overflow: hidden;
        }

        .support-card-header {
            padding: 20px 24px;
            border-bottom: 1px solid #f3f4f6;
            display: flex;
            align-items: center;
            gap: 12px;
            background: #ffffff;
        }

        .support-card-header h3 {
            font-size: 16px;
            font-weight: 600;
            color: #111827;
            margin: 0;
        }

        .support-card-icon {
            width: 20px;
            height: 20px;
            color: #1e60eb;
        }

        .support-card-body {
            padding: 24px;
        }

        .support-form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 20px;
        }

        .support-form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            grid-template-areas:
                "name contact"
                "module category"
                "subject severity"
                "description attachments";
            gap: 24px 20px;
        }

        .support-form-grid.role-7 {
            grid-template-areas:
                "onbehalf name"
                "contact module"
                "category severity"
                "subject attachments"
                "description attachments";
        }

        @media (max-width: 767px) {
            .support-form-row {
                grid-template-columns: 1fr;
                gap: 16px;
            }
            .support-form-grid {
                display: flex;
                flex-direction: column;
                gap: 16px;
            }
        }

        .support-form-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .support-form-group.full-width {
            grid-column: span 2;
        }

        @media (max-width: 767px) {
            .support-form-group.full-width {
                grid-column: span 1;
            }
        }

        .support-label {
            font-size: 13px;
            font-weight: 600;
            color: #374151;
            margin: 0;
        }

        .support-required {
            color: #ef4444;
            margin-left: 2px;
        }

        .support-input, .support-select {
            width: 100%;
            padding: 10px 14px;
            font-size: 14px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            background-color: #ffffff;
            color: #1f2937;
            transition: all 0.2s;
            height: 42px;
        }

        .support-input::placeholder {
            color: #9ca3af;
        }

        .support-input:focus, .support-select:focus {
            outline: none;
            border-color: #1e60eb;
            box-shadow: 0 0 0 3px rgba(30, 96, 235, 0.12);
        }

        .support-input[readonly] {
            background-color: #f9fafb;
            color: #4b5563;
            cursor: not-allowed;
            border-color: #e5e7eb;
        }

        .support-textarea {
            width: 100%;
            padding: 12px 14px;
            font-size: 14px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            min-height: 100px;
            resize: vertical;
            transition: all 0.2s;
        }

        .support-textarea::placeholder {
            color: #9ca3af;
        }

        .support-textarea:focus {
            outline: none;
            border-color: #1e60eb;
            box-shadow: 0 0 0 3px rgba(30, 96, 235, 0.12);
        }

        /* Radio Buttons */
        .support-radio-group {
            display: flex;
            gap: 20px;
            align-items: center;
            padding: 4px 0;
        }

        .support-radio-label {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            font-weight: 500;
            color: #374151;
            cursor: pointer;
            margin: 0;
        }

        .support-radio-input {
            width: 18px;
            height: 18px;
            border: 1px solid #d1d5db;
            border-radius: 50%;
            outline: none;
            cursor: pointer;
            position: relative;
            -webkit-appearance: none;
            appearance: none;
            background: #ffffff;
            transition: all 0.2s;
        }

        .support-radio-input:checked {
            border-color: #1e60eb;
            background-color: #1e60eb;
        }

        .support-radio-input:checked::before {
            content: '';
            position: absolute;
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #ffffff;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
        }

        /* Drag & Drop uploader style */
        .support-upload-zone {
            border: 2px dashed #d1d5db;
            border-radius: 8px;
            padding: 8px;
            text-align: center;
            background: #f9fafb;
            cursor: pointer;
            transition: all 0.2s;
            display: flex;
            flex-direction: column;
            align-items: center;
            /* gap: 8px; */
            margin-bottom: 0;
        }

        .support-upload-zone:hover {
            border-color: #1e60eb;
            background: #f3f7ff;
        }

        .support-upload-icon-wrapper {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: rgba(30, 96, 235, 0.06);
            color: #1e60eb;
        }

        .support-upload-icon {
            width: 20px;
            height: 20px;
        }

        .support-upload-text {
            font-size: 14px;
            color: #4b5563;
        }

        .support-upload-browse {
            color: #1e60eb;
            font-weight: 600;
        }

        .support-upload-note {
            font-size: 12px;
            color: #9ca3af;
        }

        /* Sidebar components */
        .hours-time {
            font-size: 15px;
            font-weight: 600;
            color: #374151;
        }

        .hours-status {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            font-weight: 500;
            color: #10b981;
            margin-top: 10px;
        }

        .status-dot {
            width: 8px;
            height: 8px;
            background-color: #10b981;
            border-radius: 50%;
            display: inline-block;
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.2);
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% {
                transform: scale(0.95);
                box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.4);
            }
            70% {
                transform: scale(1);
                box-shadow: 0 0 0 6px rgba(16, 185, 129, 0);
            }
            100% {
                transform: scale(0.95);
                box-shadow: 0 0 0 0 rgba(16, 185, 129, 0);
            }
        }

        .specialists-banner {
            position: relative;
            height: 215px;
            border-radius: 12px;
            overflow: hidden;
            display: flex;
            align-items: flex-end;
            padding: 24px;
            background-size: cover;
            background-position: center;
            box-shadow: inset 0 -80px 80px -20px rgba(0, 0, 0, 0.75);
        }

        .specialists-banner-text {
            color: #ffffff;
            font-size: 16px;
            font-weight: 600;
            line-height: 1.4;
            z-index: 1;
            text-shadow: 0 2px 4px rgba(0,0,0,0.3);
        }

        /* Resolution Timeline Styles */
        .resolution-timeline-card {
            /* background-color: #FFF !important; */
            /* border-left: 4px solid #d97706 !important; */
            /* border-top-left-radius: 0px !important; */
            /* border-bottom-left-radius: 0px !important; */

            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02), 0 4px 12px rgba(0, 0, 0, 0.03);
            margin-bottom: 24px;
            overflow: hidden;
        }

        .resolution-title {
            font-size: 15px;
            font-weight: 700;
            color: #854d0e;
            margin-top: 0;
            margin-bottom: 12px;
        }

        .resolution-intro {
            font-size: 13px;
            color: #4b5563;
            line-height: 1.5;
            margin-bottom: 12px;
        }

        .resolution-list {
            list-style-type: disc;
            padding-left: 20px;
            margin-bottom: 16px;
            font-size: 13px;
            color: #1f2937;
        }

        .resolution-list li {
            margin-bottom: 6px;
        }

        .resolution-list li strong {
            font-weight: 600;
        }

        .resolution-footer {
            font-size: 12px;
            color: #6b7280;
            margin-bottom: 0;
            border-top: 1px dashed #e5e7eb;
            padding-top: 10px;
            font-style: italic;
        }

        .support-actions-row {
            grid-column: span 2;
            margin-top: 24px;
        }

        /* Form action buttons */
        .support-form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            margin-top: 24px;
            padding-top: 20px;
            border-top: 1px solid #e5e7eb;
        }

        .support-sidebar-actions {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .support-actions-full-width {
            display: flex;
            gap: 16px;
            width: 100%;
        }

        .support-actions-full-width button {
            flex: 1;
            height: 46px;
            font-size: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .support-btn-primary {
            background-color: #1e60eb;
            color: #ffffff;
            font-weight: 600;
            font-size: 14px;
            padding: 10px 24px;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            transition: all 0.2s;
            box-shadow: 0 4px 12px rgba(30, 96, 235, 0.15);
        }

        .support-btn-primary:hover {
            background-color: #0c42be;
            box-shadow: 0 4px 16px rgba(12, 66, 190, 0.2);
            transform: translateY(-1px);
        }

        .support-btn-secondary {
            background-color: #f3f4f6;
            color: #4b5563;
            font-weight: 600;
            font-size: 14px;
            padding: 10px 24px;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            transition: all 0.2s;
        }

        .support-btn-secondary:hover {
            background-color: #e5e7eb;
            color: #1f2937;
        }

        /* Select2 overrides inside our container */
        .support-ticket-system .select2-container {
            width: 100% !important;
        }

        .support-ticket-system .select2-container .select2-selection--single {
            height: 42px !important;
            border: 1px solid #d1d5db !important;
            border-radius: 8px !important;
            padding: 8px 12px !important;
            background-color: #ffffff !important;
            display: flex;
            align-items: center;
        }

        .support-ticket-system .select2-container--default .select2-selection--single .select2-selection__rendered {
            color: #1f2937 !important;
            line-height: normal !important;
            padding-left: 0 !important;
            font-size: 14px !important;
        }

        .support-ticket-system .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 40px !important;
            right: 12px !important;
        }

        .support-ticket-system .select2-container--default .select2-selection--single .select2-selection__arrow b {
            border-color: #4b5563 transparent transparent transparent !important;
            border-width: 5px 4px 0 4px !important;
        }

        .support-ticket-system .select2-container--default.select2-container--open .select2-selection__arrow b {
            border-color: transparent transparent #4b5563 transparent !important;
            border-width: 0 4px 5px 4px !important;
        }

        .support-ticket-system .select2-container--default.select2-container--focus .select2-selection--single {
            border-color: #1e60eb !important;
            box-shadow: 0 0 0 3px rgba(30, 96, 235, 0.12) !important;
        }

        .support-ticket-system .select2-container.select2-is-invalid .select2-selection--single {
            border-color: #ef4444 !important;
        }

        .support-ticket-system .select2-container.select2-is-invalid.select2-container--focus .select2-selection--single {
            border-color: #ef4444 !important;
            box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.12) !important;
        }
    </style>