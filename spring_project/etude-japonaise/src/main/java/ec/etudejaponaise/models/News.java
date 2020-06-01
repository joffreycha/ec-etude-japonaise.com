package ec.etudejaponaise.models;

import java.time.LocalDate;

import javax.persistence.Entity;
import javax.persistence.GeneratedValue;
import javax.persistence.Id;

import lombok.AllArgsConstructor;
import lombok.Data;
import lombok.NoArgsConstructor;

@Data
@NoArgsConstructor
@AllArgsConstructor
@Entity
public class News {

	@Id @GeneratedValue private Long id;
	private String title;
	private String content;
	private LocalDate date;
	private String picture;
	private String pictureName;
	
}
