ALTER TABLE year
ADD CONSTRAINT fk_university
  FOREIGN KEY (university_id) 
  REFERENCES UNIVERSITY(UNIVERSITY_ID)
  ON DELETE CASCADE
  ON UPDATE CASCADE;

ALTER TABLE year
MODIFY university_id INT NOT NULL;


ALTER TABLE modules_uh
ADD CONSTRAINT fk_year
  FOREIGN KEY (year_id) 
  REFERENCES year(ID_year)
  ON DELETE CASCADE
  ON UPDATE CASCADE;


ALTER TABLE content
ADD CONSTRAINT fk_module_content
  FOREIGN KEY (module_id) 
  REFERENCES modules_uh(ID_module)
  ON DELETE CASCADE
  ON UPDATE CASCADE;



  -- Add Foreign Key Constraint for `user_id`
ALTER TABLE contributions
ADD CONSTRAINT fk_user_contributions
  FOREIGN KEY (user_id) 
  REFERENCES USER(USERID)
  ON DELETE SET NULL
  ON UPDATE CASCADE;

-- Add Foreign Key Constraint for `university_id`
ALTER TABLE contributions
ADD CONSTRAINT fk_university_contributions
  FOREIGN KEY (university_id) 
  REFERENCES UNIVERSITY(UNIVERSITY_ID)
  ON DELETE CASCADE
  ON UPDATE CASCADE;

-- Add Foreign Key Constraint for `year_id`
ALTER TABLE contributions
ADD CONSTRAINT fk_year_contributions
  FOREIGN KEY (year_id) 
  REFERENCES year(ID_year)
  ON DELETE CASCADE
  ON UPDATE CASCADE;

-- Add Foreign Key Constraint for `module_id`
ALTER TABLE contributions
ADD CONSTRAINT fk_module_contributions
  FOREIGN KEY (module_id) 
  REFERENCES modules_uh(ID_module)
  ON DELETE CASCADE
  ON UPDATE CASCADE;



ALTER TABLE contact_messages
ADD CONSTRAINT fk_user_contact
  FOREIGN KEY (user_id) 
  REFERENCES USER(USERID)
  ON DELETE SET NULL
  ON UPDATE CASCADE;


