-- Allow weight_kg and muac_cm to be NULL in dsp_monitoring
-- Required for OPT Plus follow-up imports (follow-up columns contain dates only;
-- health workers fill in actual measurements later via the DSP tracker)
ALTER TABLE dsp_monitoring MODIFY weight_kg DECIMAL(5,2) DEFAULT NULL;
ALTER TABLE dsp_monitoring MODIFY muac_cm   DECIMAL(4,2) DEFAULT NULL;
