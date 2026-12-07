#!/usr/bin/env bash
# Carry an email-platform unsubscribe back to Benecaster now, instead of waiting for the hourly check

# Queue every show's check, then let the sync queue read the platform and send the opt-outs.
wp cron event run benecaster_email_marketing_check_unsubscribes
wp cron event run benecaster_email_marketing_run_queue
wp cron event run benecaster_email_marketing_run_queue
